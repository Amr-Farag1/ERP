<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Validation\Rule;
use App\Services\StockService;

class StockMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = StockMovement::with(['product', 'warehouse', 'user']);

        if ($request->warehouse_id) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->type) {
            $query->where('type', $request->type);
        }
        if ($request->search) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%");
            });
        }
        $movements = $query->latest()->paginate(10)->withQueryString();

        $warehouses = Warehouse::where('is_active', true)->get();
        $types = ['purchase', 'sale', 'adjustment_in', 'adjustment_out',
            'transfer_in', 'transfer_out', 'purchase_return', 'sale_return',
        ];

        return view('dashboard.stock-movements.index', compact('movements', 'warehouses', 'types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::where('is_active', true)->get();
        $warehouses = Warehouse::where('is_active', true)->get();

        return view('dashboard.stock-movements.create', compact('products', 'warehouses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, StockService $stockService)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'warehouse_id' => [
                'required', 'integer',
                Rule::exists('warehouses', 'id')->where('is_active', true)],
            'quantity' => 'required|numeric|min:0.001',
            'unit_cost' => 'nullable|numeric|min:0',
            'type' => 'required|in:adjustment_in,adjustment_out',
            'notes' => 'nullable|string|max:1000',
        ]);

        $stockService->adjustStock($data);
        return redirect()->route('stock-movements.index')
            ->with('success', 'Stock movement created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(StockMovement $stockMovement)
    {
        $stockMovement->load(['product', 'warehouse', 'user']);

        return view('dashboard.stock-movements.show', compact('stockMovement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        abort(403, 'Stock movements cannot be edited.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        abort(403, 'Stock movements cannot be updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        abort(403, 'Stock movements cannot be deleted.');
    }
}
