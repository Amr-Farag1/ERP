<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    protected $purchaseService;

    public function __construct(PurchaseService $purchaseService)
    {
        $this->purchaseService = $purchaseService;
    }

    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'warehouse', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                        $supplierQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $purchases = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => Purchase::count(),
            'draft' => Purchase::where('status', 'draft')->count(),
            'completed' => Purchase::where('status', 'completed')->count(),
            'total_amount' => Purchase::where('status', 'completed')->sum('total'),
        ];

        return view('dashboard.purchases.index', compact('purchases', 'stats'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $warehouses = Warehouse::all();
        $products = Product::with('productUnits.unit')->get();

        $nextNumber = (Purchase::max('id') ?? 0) + 1;
        $invoiceNumber = 'PUR-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        return view('dashboard.purchases.create', compact(
            'suppliers',
            'warehouses',
            'products',
            'invoiceNumber'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'purchase_date' => 'required|date',
            'discount' => 'nullable|numeric|min:0',
            'additional_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.product_unit_id' => 'required|exists:product_units,id',
            'items.*.quantity' => 'required|numeric|gt:0',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
        ]);

        $purchase = $this->purchaseService->processPurchase($data);

        return redirect()->route('purchases.show', $purchase)
            ->with('success', 'Purchase created successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load([
            'supplier',
            'warehouse',
            'user',
            'purchaseItems.product',
            'purchaseItems.productUnit.unit'
        ]);

        return view('dashboard.purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase)
    {
        abort_unless($purchase->status == 'draft', 403);

        $purchase->load([
            'purchaseItems.product',
            'purchaseItems.productUnit.unit'
        ]);

        $suppliers = Supplier::all();
        $warehouses = Warehouse::all();
        $products = Product::with('productUnits.unit')->get();

        return view('dashboard.purchases.edit', compact('purchase', 'suppliers', 'warehouses', 'products'
        ));
    }

    public function update(Request $request, Purchase $purchase)
    {
        abort_unless($purchase->status == 'draft', 403);
        $data = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'purchase_date' => 'required|date',
            'discount' => 'nullable|numeric|min:0',
            'additional_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.product_unit_id' => 'required|exists:product_units,id',
            'items.*.quantity' => 'required|numeric|gt:0',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
        ]);

        $this->purchaseService->updatePurchase($purchase, $data);
        return redirect()->route('purchases.show', $purchase)
            ->with('success', 'Purchase updated successfully.');
    }

    public function receive(Purchase $purchase)
    {
        $this->purchaseService->receivePurchase($purchase);
        return redirect()->route('purchases.show', $purchase)
            ->with('success', 'Purchase received successfully.');
    }

    public function destroy(Purchase $purchase)
    {
        abort_unless($purchase->status == 'draft', 403);
        DB::transaction(function () use ($purchase) {
            $purchase->purchaseItems()->delete();
            $purchase->delete();
        });
        return redirect()->route('purchases.index')
            ->with('success', 'Purchase deleted successfully.');
    }
}
