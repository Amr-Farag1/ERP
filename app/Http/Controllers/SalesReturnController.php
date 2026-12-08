<?php

namespace App\Http\Controllers;

use App\Models\Cashbox;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SalesReturn;
use App\Services\SalesReturnService;
use Illuminate\Http\Request;

class SalesReturnController extends Controller
{
    protected $salesReturnService;

    public function __construct(SalesReturnService $salesReturnService)
    {
        $this->salesReturnService = $salesReturnService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salesReturns = SalesReturn::with(['sale', 'customer', 'user'])->latest()->paginate(10);
        return view('dashboard.sales-returns.index', compact('salesReturns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sales = Sale::where('status', 'completed')->with(['customer', 'saleItems.product', 'saleItems.productUnit.unit'])
        ->latest()->get();

        $products = Product::where('is_active', true)->with(['productUnits.unit', 'warehouseStocks.warehouse'])
        ->orderBy('name')->get();

        $invoiceNumber = $this->salesReturnService->generateInvoiceNumber();
        return view('dashboard.sales-returns.create', compact('sales', 'products', 'invoiceNumber'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $salesReturn = $this->salesReturnService->createReturn(
            $request->all()
        );

        return redirect()->route('sales-returns.show', $salesReturn)
            ->with('success', 'Sales return created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SalesReturn $salesReturn)
    {
        $salesReturn->load([
            'sale',
            'customer',
            'user',
            'items.product',
            'items.productUnit.unit',
            'cashbox',
            'cashTransactions'
        ]);
        $cashboxes = Cashbox::where('is_active', true)->with('branch')->orderBy('name')->get();

        return view('dashboard.sales-returns.show', compact('salesReturn','cashboxes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SalesReturn $salesReturn)
    {
        abort(403, 'Sales returns cannot be edited.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SalesReturn $salesReturn)
    {
        abort(403, 'Sales returns cannot be updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SalesReturn $salesReturn)
    {
        $this->salesReturnService->cancelReturn($salesReturn->id);

        return redirect()->route('sales-returns.index')
            ->with('success', 'Sales return cancelled successfully.');
    }

    public function settle(Request $request, SalesReturn $salesReturn)
    {
        $this->salesReturnService->settleReturn(
            $salesReturn->id,
            $request->all()
        );

        return redirect()->route('sales-returns.show', $salesReturn)
            ->with('success', 'Sales return settled successfully.');
    }

    public function receiveDeferred(Request $request, SalesReturn $salesReturn)
    {
        $data = $request->validate([
            'cashbox_id' => 'required|integer|exists:cashboxes,id',
            'amount' => 'required|numeric|gt:0',
        ]);
        $this->salesReturnService->settleDeferredAmount(
            $salesReturn->id,
            $data['cashbox_id'],
            $data['amount']
        );
        return redirect()->route('sales-returns.show', $salesReturn)
            ->with('success', 'Deferred amount received successfully.');
    }
}
