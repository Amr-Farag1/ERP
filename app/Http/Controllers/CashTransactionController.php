<?php

namespace App\Http\Controllers;

use App\Models\Cashbox;
use App\Models\CashTransaction;
use App\Services\CashTransactionService;
use Illuminate\Http\Request;

class CashTransactionController extends Controller
{
    protected $cashTransactionService;

    public function __construct(CashTransactionService $cashTransactionService)
    {
        $this->cashTransactionService = $cashTransactionService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = CashTransaction::with(['cashbox', 'user'])->latest('transaction_date')->paginate(10);
        return view('dashboard.cash-transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cashboxes = Cashbox::where('is_active', true)->get();
        return view('dashboard.cash-transactions.create', compact('cashboxes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->cashTransactionService->createTransaction($request->all());

        return redirect()->route('cash-transactions.index')
            ->with('success', 'Cash transaction created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CashTransaction $cashTransaction)
    {
        $cashTransaction->load(['cashbox', 'user', 'reference']);
        return view('dashboard.cash-transactions.show', compact('cashTransaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        abort(403, 'Cash transactions cannot be edited.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        abort(403, 'Cash transactions cannot be updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        abort(403, 'Cash transactions cannot be deleted.');
    }
}
