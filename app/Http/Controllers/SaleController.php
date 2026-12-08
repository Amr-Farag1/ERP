<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Warehouse;
use App\Services\SalesService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    protected SalesService $salesService;

    public function __construct(SalesService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index()
    {
        $sales = Sale::with(['customer', 'warehouse', 'user'])->latest()->paginate(10);
        return view('dashboard.sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('name')->get();
        $products = Product::with('productUnits.unit')->orderBy('name')->get();

        return view('dashboard.sales.create', compact('customers','warehouses','products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'warehouse_id' => ['required', 'exists:warehouses,id'],
            'sale_date' => ['required', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'additional_cost' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.product_unit_id' => ['required', 'exists:product_units,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $sale = $this->salesService->processSale($data);
        return redirect()->route('sales.show', $sale)
            ->with('success', 'Sale invoice created successfully.');
    }

    public function show(Sale $sale)
    {
        $sale->load([
            'customer',
            'warehouse',
            'user',
            'saleItems.product',
            'saleItems.productUnit.unit',
        ]);

        return view('dashboard.sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        abort_unless($sale->status === 'draft', 403);
        $sale->load('saleItems.productUnit.unit');

        $customers = Customer::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('name')->get();
        $products = Product::with('productUnits.unit')->orderBy('name')->get();

        return view('dashboard.sales.edit', compact('sale', 'customers', 'warehouses', 'products'));
    }

    public function update(Request $request, Sale $sale)
    {
        abort_unless($sale->status === 'draft', 403);
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'warehouse_id' => ['required', 'exists:warehouses,id'],
            'sale_date' => ['required', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'additional_cost' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.product_unit_id' => ['required', 'exists:product_units,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $this->salesService->updateSale($sale, $data);

        return redirect()->route('sales.show', $sale)
            ->with('success', 'Sale invoice updated successfully.');
    }

    public function complete(Request $request, Sale $sale)
    {
        $data = $request->validate([
            'cashbox_id' => [
                $sale->paid_amount > 0 ? 'required' : 'nullable',
                'integer',
                'exists:cashboxes,id',
            ],
        ]);

        $this->salesService->completeSale(
            $sale,
            $data['cashbox_id'] ?? null
        );
        return redirect()->route('sales.show', $sale)
            ->with('success', 'Sale completed successfully.');
    }

    public function destroy(Sale $sale)
    {
        $this->salesService->cancelSale($sale);

        return redirect()->route('sales.index')
            ->with('success', 'Sale invoice cancelled successfully.');
    }

    public function downloadPdf(Sale $sale)
    {
        $sale->load([
            'customer',
            'warehouse',
            'user',
            'saleItems.product',
            'saleItems.productUnit.unit',
        ]);

        $pdf = Pdf::loadView('dashboard.sales.pdf.invoice',compact('sale')
        )->setPaper('a4', 'portrait');

        return $pdf->download($sale->invoice_number . '.pdf');
    }
}
