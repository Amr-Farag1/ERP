<?php

namespace App\Services;

use App\Models\Cashbox;
use App\Models\CashTransaction;
use App\Models\CustomerPayment;
use App\Models\Expense;
use App\Models\PurchaseReturn;
use App\Models\SalesReturn;
use App\Models\SupplierPayment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CashTransactionService
{
    public function validateTransaction(array $data, Cashbox $cashbox): array
    {
        $validated = Validator::make($data, [
            'cashbox_id' => ['required', 'integer', 'exists:cashboxes,id'],
            'type' => ['required', Rule::in(['in', 'out'])],
            'transaction_kind' => ['required', Rule::in(['original', 'adjustment', 'cancellation'])],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string'],
        ])->validate();
        if ($validated['cashbox_id'] != $cashbox->id) {
            throw ValidationException::withMessages([
                'cashbox_id' => 'Invalid cashbox.',
            ]);
        }
        if (! $cashbox->is_active) {
            throw ValidationException::withMessages([
                'cashbox_id' => 'The selected cashbox is inactive.',
            ]);
        }

        return $validated;
    }

    public function createTransaction(array $data, ?Model $reference = null)
    {
        return DB::transaction(function () use ($data, $reference) {
            $data['transaction_kind'] ??= 'original';
            $cashboxId = Validator::make($data, [
                'cashbox_id' => ['required', 'integer', 'exists:cashboxes,id'],
            ])->validate()['cashbox_id'];
            $cashbox = Cashbox::whereKey($cashboxId)->lockForUpdate()->firstOrFail();
            $validated = $this->validateTransaction($data, $cashbox);
            $this->validateReferenceBranch($cashbox, $reference);
            if ($reference && ! method_exists($reference, 'cashTransactions')) {
                throw ValidationException::withMessages([
                    'reference' => 'Invalid reference.',
                ]);
            }
            $amount = $validated['amount'];
            if ($validated['type'] === 'out') {
                if ($cashbox->current_balance < $amount) {
                    throw ValidationException::withMessages([
                        'current_balance' => 'Current balance is less than requested amount.',
                    ]);
                }
                $cashbox->current_balance -= $amount;
            } else {
                $cashbox->current_balance += $amount;
            }
            $cashbox->save();
            $transactionData = [
                'cashbox_id' => $cashbox->id,
                'user_id' => Auth::id(),
                'type' => $validated['type'],
                'transaction_kind' => $validated['transaction_kind'],
                'amount' => $amount,
                'transaction_date' => $validated['transaction_date'],
                'description' => $validated['description'] ?? null,
            ];
            if ($reference !== null) {
                return $reference->cashTransactions()->create($transactionData);
            }

            return CashTransaction::create($transactionData);
        });
    }

    public function getBalance(int $id)
    {
        $cashbox = Cashbox::findOrFail($id);
        $current_balance = $cashbox->current_balance;

        return $current_balance;
    }

    public function getTransactions(int $id, array $filters = [])
    {
        $cashbox = Cashbox::findOrFail($id);
        $transactions = $cashbox->cashTransactions();
        $transactions->when($filters['from_date'] ?? null, function ($query, $fromDate) {
            $query->whereDate('transaction_date', '>=', $fromDate);
        });
        $transactions->when($filters['to_date'] ?? null, function ($query, $toDate) {
            $query->whereDate('transaction_date', '<=', $toDate);
        });

        return $transactions->orderByDesc('transaction_date')->orderByDesc('id')->paginate(10);
    }

    private function validateReferenceBranch(Cashbox $cashbox, ?Model $reference): void {
        $branchId = null;
        if ($reference instanceof CustomerPayment) {
            $branchId = $reference->sale?->warehouse?->branch_id;
        } elseif ($reference instanceof SupplierPayment) {
            $branchId = $reference->purchase?->warehouse?->branch_id;
        } elseif ($reference instanceof SalesReturn) {
            $branchId = $reference->sale?->warehouse?->branch_id;
        } elseif ($reference instanceof PurchaseReturn) {
            $branchId = $reference->purchase?->warehouse?->branch_id;
        } elseif ($reference instanceof Expense) {
            $branchId = $reference->cashbox?->branch_id;
        }

        if (
            $branchId !== null &&
            (int) $branchId !== (int) $cashbox->branch_id
        ) {
            throw ValidationException::withMessages([
                'cashbox_id' => 'Cashbox must belong to the same branch as the operation.',
            ]);
        }
    }
}
