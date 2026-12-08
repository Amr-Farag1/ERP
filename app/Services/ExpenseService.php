<?php

namespace App\Services;

use App\Models\Expense;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ExpenseService
{
    protected CashTransactionService $cashTransactionService;

    public function __construct(CashTransactionService $cashTransactionService)
    {
        $this->cashTransactionService = $cashTransactionService;
    }

    public function validateExpense(array $data)
    {
        return Validator::make($data, [
            'cashbox_id' => ['required', 'integer', 'exists:cashboxes,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:255'],
        ])->validate();
    }

    public function validateExpenseUpdate(array $data)
    {
        return Validator::make($data, [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'category' => ['sometimes', 'required', 'string', 'max:255'],
            'amount' => ['sometimes', 'required', 'numeric', 'min:0.01'],
            'expense_date' => ['sometimes', 'required', 'date', 'before_or_equal:today'],
            'description' => ['sometimes', 'nullable', 'string', 'max:255'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:255'],
        ])->validate();
    }

    public function createExpense(array $data)
    {
        return DB::transaction(function () use ($data) {
            $validated = $this->validateExpense($data);
            $expense = Expense::create([
                'cashbox_id' => $validated['cashbox_id'],
                'user_id' => Auth::id(),
                'title' => $validated['title'],
                'category' => $validated['category'],
                'amount' => $validated['amount'],
                'expense_date' => $validated['expense_date'],
                'description' => $validated['description'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
            $this->cashTransactionService->createTransaction([
                'cashbox_id' => $expense->cashbox_id,
                'type' => 'out',
                'transaction_kind' => 'original',
                'amount' => $expense->amount,
                'transaction_date' => $expense->expense_date,
                'description' => $expense->description ?? $expense->title,
            ], $expense);

            return $expense;
        });
    }

    public function updateExpense(array $data, int $id)
    {
        return DB::transaction(function () use ($data, $id) {

            if (empty($data)) {
                throw ValidationException::withMessages([
                    'expense' => 'No data provided.',
                ]);
            }
            $expense = Expense::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($expense->is_cancelled) {
                throw ValidationException::withMessages([
                    'expense' => 'Cannot update cancelled expense.',
                ]);
            }
            $validated = $this->validateExpenseUpdate($data);
            $newAmount = $validated['amount'] ?? $expense->amount;
            if ($newAmount != $expense->amount) {
                $this->cashTransactionService->createTransaction([
                    'cashbox_id' => $expense->cashbox_id,
                    'type' => 'in',
                    'transaction_kind' => 'adjustment',
                    'amount' => $expense->amount,
                    'transaction_date' => now()->toDateString(),
                    'description' => 'Expense adjustment',
                ], $expense);
                $this->cashTransactionService->createTransaction([
                    'cashbox_id' => $expense->cashbox_id,
                    'type' => 'out',
                    'transaction_kind' => 'adjustment',
                    'amount' => $newAmount,
                    'transaction_date' => now()->toDateString(),
                    'description' => 'Expense adjustment',
                ], $expense);
            }
            $expense->update($validated);

            return $expense;
        });
    }

    public function cancelExpense(int $id)
    {
        return DB::transaction(function () use ($id) {
            $expense = Expense::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($expense->is_cancelled) {
                throw ValidationException::withMessages([
                    'expense' => 'Expense already cancelled.',
                ]);
            }
            $this->cashTransactionService->createTransaction([
                'cashbox_id' => $expense->cashbox_id,
                'type' => 'in',
                'transaction_kind' => 'cancellation',
                'amount' => $expense->amount,
                'transaction_date' => now()->toDateString(),
                'description' => 'Expense cancellation',
            ], $expense);
            $expense->update([
                'is_cancelled' => true,
                'cancelled_at' => now(),
            ]);

            return $expense;
        });
    }

    public function calculateExpenses(array $filters = [])
    {
        return Expense::query()->where('is_cancelled', false)
            ->when($filters['from_date'] ?? null, function ($query, $date) {
                $query->whereDate('expense_date', '>=', $date);
            })
            ->when($filters['to_date'] ?? null, function ($query, $date) {
                $query->whereDate('expense_date', '<=', $date);
            })->sum('amount');
    }

    public function getExpenses(int $cashboxId, array $filters = [])
    {
        return Expense::query()->where('cashbox_id', $cashboxId)->where('is_cancelled', false)
            ->when($filters['from_date'] ?? null, function ($query, $date) {
                $query->whereDate('expense_date', '>=', $date);
            })
            ->when($filters['to_date'] ?? null, function ($query, $date) {
                $query->whereDate('expense_date', '<=', $date);
            })
            ->latest('expense_date')->paginate(10);
    }
}
