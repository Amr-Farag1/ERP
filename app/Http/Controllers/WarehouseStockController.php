<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;

class WarehouseStockController extends Controller
{
    public function index(Request $request)
    {
        $query = WarehouseStock::with(['product', 'warehouse']);

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $stocks = $query->paginate(10)->withQueryString();

        $warehouses = Warehouse::orderBy('name')->get();
        return view('dashboard.warehouse_stocks.index', compact('stocks','warehouses'));
    }

    public function create()
    {
        abort(403, 'Warehouse stocks cannot be created directly.');
    }

    public function store(Request $request)
    {
        abort(403, 'Use StockService to adjust warehouse stock.');
    }

    public function show(WarehouseStock $warehouseStock)
    {
        $stock = $warehouseStock->load(['product', 'warehouse']);

        return view('dashboard.warehouse_stocks.show', compact('stock'));
    }

    public function edit(string $id)
    {
        abort(403, 'Warehouse stocks cannot be edited directly.');
    }

    public function update(Request $request, string $id)
    {
        abort(403, 'Use StockService to adjust warehouse stock.');
    }

    public function destroy(string $id)
    {
        abort(403, 'Warehouse stocks cannot be deleted.');
    }
}
