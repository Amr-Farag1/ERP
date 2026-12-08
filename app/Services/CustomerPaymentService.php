<?php

namespace App\Services;

use App\Models\Sale;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CustomerPaymentService
{
    protected CashTransactionService $cashTransactionService;
    public function __construct(CashTransactionService $cashTransactionService)
    {
        $this->cashTransactionService = $cashTransactionService;
    }


public function calculateRemainingAmount(Sale $sale): float
{
    $totalPaid = $sale->customerPayments()->sum('amount');
    $returns = $sale->salesReturns()->where('status', 'completed');
    $returnedItemsTotal = $returns->sum('old_items_total');
    $replacementItemsTotal = $returns->sum('new_items_total');
    return $sale->total - $returnedItemsTotal + $replacementItemsTotal - $totalPaid;
}


    public function validatePaymentAmount(float $remainingAmount, float $amount): void
    {
        if ($amount <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Payment amount must be greater than zero.',
            ]);
        }

        if ($amount > $remainingAmount) {
            throw ValidationException::withMessages([
                'amount' => 'Payment amount exceeds remaining balance.',
            ]);
        }
    }

    public function registerPayment(int $saleId, array $data)
    {
        return DB::transaction(function () use ($data, $saleId) {

            $validated = Validator::make($data, [
                'amount' => ['required', 'numeric', 'min:0.01'],
                'cashbox_id' => ['required', 'integer', 'exists:cashboxes,id'],
                'payment_method' => ['sometimes', 'string', 'max:255'],
                'reference_number' => ['nullable', 'string', 'max:255'],
                'notes' => ['nullable', 'string'],
            ])->validate();

            $sale = Sale::whereKey($saleId)->lockForUpdate()->firstOrFail();
            if ($sale->status !== 'completed') {
                throw ValidationException::withMessages([
                    'status' => 'Sale not completed.',
                ]);
            }
            $remainingAmount = $this->calculateRemainingAmount($sale);
            $this->validatePaymentAmount(
                $remainingAmount,
             $validated['amount']
            );

            $payment = $sale->customerPayments()->create([
                'user_id' => Auth::id(),
                'cashbox_id' => $validated['cashbox_id'],
                'amount' => $validated['amount'],
                'payment_date' => now()->toDateString(),
                'payment_method' => $validated['payment_method'] ?? 'cash',
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $this->cashTransactionService->createTransaction([
                'cashbox_id' => $payment->cashbox_id,
                'type' => 'in',
                'transaction_kind' => 'original',
                'amount' => $payment->amount,
                'transaction_date' => $payment->payment_date,
                'description' => $payment->notes ?? 'Customer payment',
            ], $payment);

            $sale->update([
                'paid_amount' => $sale->customerPayments()->sum('amount'),
            ]);

            return $payment;
        });
    }
}
