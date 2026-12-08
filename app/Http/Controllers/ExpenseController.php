<?php

namespace App\Http\Controllers;

use App\Models\Cashbox;
use App\Models\Expense;
use App\Services\ExpenseService;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    protected $expenseService;

    public function __construct(ExpenseService $expenseService)
    {
        $this->expenseService = $expenseService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $expenses = Expense::with(['cashbox', 'user'])
            ->where('is_cancelled', false)
            ->when($request->filled('cashbox_id'), function ($query) use ($request) {
                $query->where('cashbox_id', $request->cashbox_id);
            })
            ->when($request->filled('from_date'), function ($query) use ($request) {
                $query->whereDate('expense_date', '>=', $request->from_date);
            })
            ->when($request->filled('to_date'), function ($query) use ($request) {
                $query->whereDate('expense_date', '<=', $request->to_date);
            })
            ->latest('expense_date')
            ->paginate(10)
            ->withQueryString();

        $cashboxes = Cashbox::where('is_active', true)->get();

        return view('dashboard.expenses.index', compact('expenses', 'cashboxes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cashboxes = Cashbox::where('is_active', true)->get();
        return view('dashboard.expenses.create', compact('cashboxes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $expense = $this->expenseService->createExpense($request->all());
        return redirect()->route('expenses.show', $expense)
            ->with('success', 'Expense created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense)
    {
        $expense->load(['cashbox', 'user', 'cashTransactions']);
        return view('dashboard.expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense)
    {
        abort_if($expense->is_cancelled, 403);
        return view('dashboard.expenses.edit', compact('expense'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Expense $expense)
    {
        $this->expenseService->updateExpense($request->except(['_token', '_method']),
            $expense->id
        );

        return redirect()->route('expenses.show', $expense)
            ->with('success', 'Expense updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense)
    {
        $this->expenseService->cancelExpense($expense->id);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense cancelled successfully.');
    }
}
