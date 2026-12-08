<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\Branch;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $warehouses = Warehouse::with('branch')->latest()->paginate(10);
        return view('dashboard.warehouses.index', compact('warehouses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branches = Branch::where('is_active', true)->get();

        return view('dashboard.warehouses.create', compact('branches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:255|unique:warehouses,name',
            'type' => 'required|in:warehouse,shop',
            'code' => 'required|string|max:55|unique:warehouses,code',
            'address' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        Warehouse::create($data);

        return redirect()->route('warehouses.index')
            ->with('success', 'Warehouse created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Warehouse $warehouse)
    {
        $warehouse->load(['branch', 'warehouseStocks']);

        return view('dashboard.warehouses.show', compact('warehouse'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Warehouse $warehouse)
    {
        $branches = Branch::all();

        return view('dashboard.warehouses.edit', compact('warehouse', 'branches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Warehouse $warehouse)
    {
        $data = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:255|unique:warehouses,name,' . $warehouse->id,
            'type' => 'required|in:warehouse,shop',
            'code' => 'required|string|max:55|unique:warehouses,code,' . $warehouse->id,
            'address' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        if (
            $warehouse->branch_id != $data['branch_id'] &&
            ($warehouse->warehouseStocks()->exists() || $warehouse->stockMovements()->exists() ||
                $warehouse->purchases()->exists() || $warehouse->sales()->exists() ||
                $warehouse->outgoingTransfers()->exists() || $warehouse->incomingTransfers()->exists()
            )
        ) {
            return redirect()->route('warehouses.index')
                ->with('error', 'Cannot change warehouse branch because it has existing transactions.');
        }

        $warehouse->update($data);

        return redirect()->route('warehouses.index')
            ->with('success', 'Warehouse updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Warehouse $warehouse)
    {
        if ($warehouse->warehouseStocks()->exists() || $warehouse->stockMovements()->exists() ||
            $warehouse->purchases()->exists() || $warehouse->sales()->exists() ||
            $warehouse->outgoingTransfers()->exists() || $warehouse->incomingTransfers()->exists()
        ) {
            return redirect()->route('warehouses.index')
                ->with('error', 'Cannot delete warehouse with associated records.');
        }

        $warehouse->delete();

        return redirect()->route('warehouses.index')
            ->with('success', 'Warehouse deleted successfully.');
    }
}
