<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\SupplierPayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SupplierPaymentService
{
    protected CashTransactionService $cashTransactionService;

    public function __construct(CashTransactionService $cashTransactionService)
    {
        $this->cashTransactionService = $cashTransactionService;
    }

    public function registerPayment(int $purchaseId, array $data): SupplierPayment
    {
        return DB::transaction(function () use ($purchaseId, $data) {
            $data = Validator::make($data, [
                'amount' => ['required', 'numeric', 'min:0.01'],
                'cashbox_id' => ['required', 'integer', 'exists:cashboxes,id'],
                'payment_method' => ['sometimes', 'string', 'max:255'],
                'reference_number' => ['nullable', 'string', 'max:255'],
                'notes' => ['nullable', 'string'],
            ])->validate();

            $purchase = Purchase::whereKey($purchaseId)->lockForUpdate()->firstOrFail();
            if ($purchase->status !== 'completed') {
                throw ValidationException::withMessages([
                    'purchase' => 'Purchase must be completed before payment.',
                ]);
            }

            $returns = $purchase->purchaseReturns()->where('status', 'completed');
            $returnedAmount = $purchase->purchaseReturns()->where('status', 'completed')->sum('total');
            $remainingAmount = $purchase->total - $purchase->paid_amount - $returnedAmount;
            if ($remainingAmount <= 0 || $data['amount'] > $remainingAmount) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount exceeds remaining supplier balance.',
                ]);
            }
            if ($data['amount'] > $remainingAmount) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount exceeds remaining balance.',
                ]);
            }
            $payment = $purchase->supplierPayments()->create([
                'supplier_id' => $purchase->supplier_id,
                'cashbox_id' => $data['cashbox_id'],
                'user_id' => Auth::id(),
                'amount' => $data['amount'],
                'payment_date' => now()->toDateString(),
                'payment_method' => $data['payment_method'] ?? 'cash',
                'reference_number' => $data['reference_number'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
            $this->cashTransactionService->createTransaction([
                'cashbox_id' => $payment->cashbox_id,
                'type' => 'out',
                'transaction_kind' => 'original',
                'amount' => $payment->amount,
                'transaction_date' => $payment->payment_date,
                'description' => $payment->notes ?? 'Supplier payment',
            ], $payment);
            $purchase->increment('paid_amount', $payment->amount);

            return $payment;
        });
    }
}
