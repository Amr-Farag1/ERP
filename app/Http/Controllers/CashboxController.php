<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Cashbox;
use App\Services\CashboxService;
use Illuminate\Http\Request;

class CashboxController extends Controller
{
    protected $cashboxService;

    public function __construct(CashboxService $cashboxService)
    {
        $this->cashboxService = $cashboxService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cashboxes = Cashbox::with('branch')->latest()->paginate(10);

        return view('dashboard.cashboxes.index', compact('cashboxes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branches = Branch::where('is_active', true)->get();

        return view('dashboard.cashboxes.create', compact('branches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $cashbox = $this->cashboxService->createCashbox($request->all());

        return redirect()->route('cashboxes.index')
            ->with('success', 'Cashbox created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cashbox $cashbox)
    {
        $cashbox->load('branch');
        $transactions = $cashbox->cashTransactions()->latest('transaction_date')->paginate(10);

        return view('dashboard.cashboxes.show', compact('cashbox', 'transactions'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cashbox $cashbox)
    {
        return view('dashboard.cashboxes.edit', compact('cashbox'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cashbox $cashbox)
    {
        $this->cashboxService->updateCashbox(
            $cashbox->id,
            $request->only(['name', 'code'])
        );

        return redirect()
            ->route('cashboxes.index')
            ->with('success', 'Cashbox updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cashbox $cashbox)
    {
        $this->cashboxService->closeCashbox($cashbox);

        return redirect()
            ->route('cashboxes.index')
            ->with('success', 'Cashbox closed successfully.');
    }

    /**
     * Activate a closed cashbox.
     */
    public function activate(Cashbox $cashbox)
    {
        $this->cashboxService->activateCashbox($cashbox);

        return redirect()
            ->route('cashboxes.index')
            ->with('success', 'Cashbox activated successfully.');
    }
}
