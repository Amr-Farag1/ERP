<?php

namespace App\Services;

use App\Models\CashTransaction;
use App\Models\CustomerPayment;
use App\Models\Expense;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\Sale;
use App\Models\SalesReturn;
use App\Models\SupplierPayment;
use App\Models\WarehouseStock;
use Illuminate\Support\Facades\Validator;

class ReportService
{
    private function validateFilters(array $filters): array
    {
        return Validator::make($filters, [
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ])->validate();
    }

    public function salesReport(array $filters = []): array
    {
        $filters = $this->validateFilters($filters);
        $query = Sale::where('status', 'completed');
        if (! empty($filters['branch_id'])) {
            $query->whereHas('warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        if (! empty($filters['from_date'])) {
            $query->whereDate('sale_date', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $query->whereDate('sale_date', '<=', $filters['to_date']);
        }
        $invoicesCount = $query->count();
        $totalSales = $query->sum('total');
        $paymentsQuery = CustomerPayment::query();
        if (! empty($filters['branch_id'])) {
            $paymentsQuery->whereHas('sale.warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        if (! empty($filters['from_date'])) {
            $paymentsQuery->whereDate('payment_date', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $paymentsQuery->whereDate('payment_date', '<=', $filters['to_date']);
        }
        $totalPaid = $paymentsQuery->sum('amount');
        $asOfDate = $filters['to_date'] ?? now()->toDateString();
        $salesBalance = Sale::where('status', 'completed')->whereDate('sale_date', '<=', $asOfDate);
        if (! empty($filters['branch_id'])) {
            $salesBalance->whereHas('warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        $paymentsBalance = CustomerPayment::whereDate('payment_date', '<=', $asOfDate);
        if (! empty($filters['branch_id'])) {
            $paymentsBalance->whereHas('sale.warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        $invoiceBalance = $salesBalance->sum('total') - $paymentsBalance->sum('amount');

        $returnsQuery = SalesReturn::where('status', 'completed');
        if (! empty($filters['branch_id'])) {
            $returnsQuery->whereHas('sale.warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        if (! empty($filters['from_date'])) {
            $returnsQuery->whereDate('return_date', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $returnsQuery->whereDate('return_date', '<=', $filters['to_date']);
        }
        $returnsCount = $returnsQuery->count();
        $returnedItemsTotal = $returnsQuery->sum('old_items_total');
        $replacementItemsTotal = $returnsQuery->sum('new_items_total');

        return [
            'invoices_count' => $invoicesCount,
            'total_sales' => $totalSales,
            'total_paid' => $totalPaid,
            'invoice_balance_before_returns' => $invoiceBalance,
            'returns_count' => $returnsCount,
            'returned_items_total' => $returnedItemsTotal,
            'replacement_items_total' => $replacementItemsTotal,
            'net_sales' => $totalSales - $returnedItemsTotal + $replacementItemsTotal,
        ];
    }

    public function purchasesReport(array $filters = []): array
    {
        $filters = $this->validateFilters($filters);
        $query = Purchase::where('status', 'completed');
        if (! empty($filters['branch_id'])) {
            $query->whereHas('warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        if (! empty($filters['from_date'])) {
            $query->whereDate('purchase_date', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $query->whereDate('purchase_date', '<=', $filters['to_date']);
        }
        $invoicesCount = $query->count();
        $totalPurchases = $query->sum('total');
        $paymentsQuery = SupplierPayment::query();
        if (! empty($filters['branch_id'])) {
            $paymentsQuery->whereHas('purchase.warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        if (! empty($filters['from_date'])) {
            $paymentsQuery->whereDate('payment_date', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $paymentsQuery->whereDate('payment_date', '<=', $filters['to_date']);
        }
        $totalPaid = $paymentsQuery->sum('amount');
        $asOfDate = $filters['to_date'] ?? now()->toDateString();
        $purchasesBalance = Purchase::where('status', 'completed')
        ->whereDate('purchase_date', '<=', $asOfDate);

        if (! empty($filters['branch_id'])) {
            $purchasesBalance->whereHas('warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        $paymentsBalance = SupplierPayment::whereDate('payment_date', '<=', $asOfDate);
        if (! empty($filters['branch_id'])) {
            $paymentsBalance->whereHas('purchase.warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        $invoiceBalance = $purchasesBalance->sum('total') - $paymentsBalance->sum('amount');
        $returnsQuery = PurchaseReturn::where('status', 'completed');
        if (! empty($filters['branch_id'])) {
            $returnsQuery->whereHas('purchase.warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        if (! empty($filters['from_date'])) {
            $returnsQuery->whereDate('return_date', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $returnsQuery->whereDate('return_date', '<=', $filters['to_date']);
        }
        $returnsCount = $returnsQuery->count();
        $totalReturns = $returnsQuery->sum('total');

        return [
            'invoices_count' => $invoicesCount,
            'total_purchases' => $totalPurchases,
            'total_paid' => $totalPaid,
            'invoice_balance_before_returns' => $invoiceBalance,
            'returns_count' => $returnsCount,
            'total_returns' => $totalReturns,
            'net_purchases' => $totalPurchases - $totalReturns,
        ];
    }

    public function expensesReport(array $filters = []): array
    {
        $filters = $this->validateFilters($filters);
        $query = Expense::where('is_cancelled', false);
        if (! empty($filters['branch_id'])) {
            $query->whereHas('cashbox', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        if (! empty($filters['from_date'])) {
            $query->whereDate('expense_date', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $query->whereDate('expense_date', '<=', $filters['to_date']);
        }

        return [
            'expenses_count' => $query->count(),
            'total_expenses' => $query->sum('amount'),
        ];
    }

    public function stockReport(array $filters = [])
    {
        $filters = Validator::make($filters, [
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
        ])->validate();
        $query = WarehouseStock::with(['product', 'warehouse']);
        if (! empty($filters['branch_id'])) {
            $query->whereHas('warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }

        return $query->get();
    }

    public function cashTransactionsReport(array $filters = []): array
    {
        $filters = $this->validateFilters($filters);
        $query = CashTransaction::query();
        if (! empty($filters['branch_id'])) {
            $query->whereHas('cashbox', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        if (! empty($filters['from_date'])) {
            $query->whereDate('transaction_date', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $query->whereDate('transaction_date', '<=', $filters['to_date']);
        }
        $transactionsCount = $query->count();
        $totalIn = CashTransaction::where('type', 'in')
            ->when($filters['branch_id'] ?? null, function ($query, $branchId) {
                $query->whereHas('cashbox', function ($query) use ($branchId) {
                    $query->where('branch_id', $branchId);
                });
            })
            ->when($filters['from_date'] ?? null, function ($query, $date) {
                $query->whereDate('transaction_date', '>=', $date);
            })
            ->when($filters['to_date'] ?? null, function ($query, $date) {
                $query->whereDate('transaction_date', '<=', $date);
            })->sum('amount');
        $totalOut = CashTransaction::where('type', 'out')
            ->when($filters['branch_id'] ?? null, function ($query, $branchId) {
                $query->whereHas('cashbox', function ($query) use ($branchId) {
                    $query->where('branch_id', $branchId);
                });
            })
            ->when($filters['from_date'] ?? null, function ($query, $date) {
                $query->whereDate('transaction_date', '>=', $date);
            })
            ->when($filters['to_date'] ?? null, function ($query, $date) {
                $query->whereDate('transaction_date', '<=', $date);
            })->sum('amount');

        return [
            'transactions_count' => $transactionsCount,
            'total_in' => $totalIn,
            'total_out' => $totalOut,
            'net_amount' => $totalIn - $totalOut,
        ];
    }
}
