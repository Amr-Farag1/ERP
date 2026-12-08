<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Services\PurchaseReturnService;
use Illuminate\Http\Request;

class PurchaseReturnController extends Controller
{
    protected $purchaseReturnService;

    public function __construct(PurchaseReturnService $purchaseReturnService)
    {
        $this->purchaseReturnService = $purchaseReturnService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchaseReturns = PurchaseReturn::with(['purchase', 'supplier', 'user'])->latest()->paginate(10);
        return view('dashboard.purchase-returns.index', compact('purchaseReturns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $purchases = Purchase::where('status', 'completed')
            ->with(['supplier', 'purchaseItems.product', 'purchaseItems.productUnit.unit'])->latest()->get();

        $invoiceNumber = $this->purchaseReturnService->generateInvoiceNumber();

        return view('dashboard.purchase-returns.create', compact('purchases', 'invoiceNumber'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $purchaseReturn = $this->purchaseReturnService->createReturn(
            $request->all()
        );
        return redirect()->route('purchase-returns.show', $purchaseReturn)
            ->with('success', 'Purchase return created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseReturn $purchaseReturn)
    {
        $purchaseReturn->load([
            'purchase',
            'supplier',
            'user',
            'items.product',
            'items.productUnit.unit',
            'settlementCashbox',
            'cashTransactions'
        ]);

        return view('dashboard.purchase-returns.show', compact('purchaseReturn'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseReturn $purchaseReturn)
    {
        abort(403, 'Purchase returns cannot be edited.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseReturn $purchaseReturn)
    {
        abort(403, 'Purchase returns cannot be updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PurchaseReturn $purchaseReturn)
    {
        $this->purchaseReturnService->cancelReturn($purchaseReturn->id);

        return redirect()->route('purchase-returns.index')
            ->with('success', 'Purchase return cancelled successfully.');
    }

    public function settleRefund(Request $request, PurchaseReturn $purchaseReturn)
    {
        $this->purchaseReturnService->settleRefund(
            $purchaseReturn->id,
            $request->all()
        );

        return redirect()->route('purchase-returns.show', $purchaseReturn)
            ->with('success', 'Purchase return settled successfully.');
    }

    public function receiveDeferredRefund(Request $request, PurchaseReturn $purchaseReturn)
    {
        $data = $request->validate([
            'cashbox_id' => 'required|exists:cashboxes,id',
            'amount' => 'required|numeric|gt:0',
        ]);

        $this->purchaseReturnService->receiveDeferredRefund(
            $purchaseReturn->id,
            $data['cashbox_id'],
            $data['amount']
        );

        return redirect()->route('purchase-returns.show', $purchaseReturn)
            ->with('success', 'Deferred refund received successfully.');
    }
}
