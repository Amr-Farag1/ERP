<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Expense;
use App\Models\Purchase;
use App\Models\Sale;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $reportService)
    {
        $filters = $request->validate([
            'branch_id' => 'nullable|integer|exists:branches,id',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $salesReport = $reportService->salesReport($filters);
        $purchasesReport = $reportService->purchasesReport($filters);
        $expensesReport = $reportService->expensesReport($filters);

        $totalSales = $salesReport['total_sales'];
        $salesPaid = $salesReport['total_paid'];
        $salesRemaining = $salesReport['invoice_balance_before_returns'];

        $totalPurchases = $purchasesReport['total_purchases'];
        $purchasesPaid = $purchasesReport['total_paid'];
        $purchasesRemaining = $purchasesReport['invoice_balance_before_returns'];

        $totalExpenses = $expensesReport['total_expenses'];

        $salesQuery = Sale::with(['customer', 'warehouse'])->where('status', 'completed');
        $purchasesQuery = Purchase::with(['supplier', 'warehouse'])->where('status', 'completed');
        $expensesQuery = Expense::with('cashbox')->where('is_cancelled', false);
        if (!empty($filters['branch_id'])) {
            $salesQuery->whereHas('warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
            $purchasesQuery->whereHas('warehouse', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
            $expensesQuery->whereHas('cashbox', function ($query) use ($filters) {
                $query->where('branch_id', $filters['branch_id']);
            });
        }
        if (!empty($filters['from_date'])) {
            $salesQuery->whereDate('sale_date', '>=', $filters['from_date']);
            $purchasesQuery->whereDate('purchase_date', '>=', $filters['from_date']);
            $expensesQuery->whereDate('expense_date', '>=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $salesQuery->whereDate('sale_date', '<=', $filters['to_date']);
            $purchasesQuery->whereDate('purchase_date', '<=', $filters['to_date']);
            $expensesQuery->whereDate('expense_date', '<=', $filters['to_date']);
        }

        $sales = $salesQuery->latest('sale_date')->paginate(10, ['*'], 'sales_page');
        $purchases = $purchasesQuery->latest('purchase_date')->paginate(10, ['*'], 'purchases_page');
        $expenses = $expensesQuery->latest('expense_date')->paginate(10, ['*'], 'expenses_page');
        $expensesByCategory = (clone $expensesQuery)->selectRaw('category, SUM(amount) as total')->groupBy('category')->get();
        $branches = Branch::orderBy('name')->get();

        return view('dashboard.reports.index', compact(
            'filters',
            'branches',
            'salesReport',
            'purchasesReport',
            'expensesReport',
            'totalSales',
            'salesPaid',
            'salesRemaining',
            'totalPurchases',
            'purchasesPaid',
            'purchasesRemaining',
            'totalExpenses',
            'sales',
            'purchases',
            'expenses',
            'expensesByCategory'
        ));
    }
}
