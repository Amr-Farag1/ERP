<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductUnitController extends Controller
{
    public function index()
    {
        $productUnits = ProductUnit::with(['product', 'unit'])->latest()->paginate(10);
        return view('dashboard.product-units.index', compact('productUnits'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->get();
        $units = Unit::where('is_active', true)->get();
        return view('dashboard.product-units.create', compact('products', 'units'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        DB::transaction(function () use ($data) {
            if ($data['is_base_unit']) {
                ProductUnit::where('product_id', $data['product_id'])->lockForUpdate()->update(['is_base_unit' => false]);
            }
            ProductUnit::create($data);
        });

        return redirect()->route('product-units.index')
            ->with('success', 'Product unit created successfully.');
    }
    public function show(ProductUnit $productUnit)
    {
        $productUnit->load(['product', 'unit']);
        return view('dashboard.product-units.show', compact('productUnit'));
    }

    public function edit(ProductUnit $productUnit)
    {
        $products = Product::all();
        $units = Unit::all();
        return view('dashboard.product-units.edit', compact('productUnit', 'products', 'units'));
    }

    public function update(Request $request, ProductUnit $productUnit)
    {
        $data = $request->validate($this->rules());

        $updated = DB::transaction(function () use ($data, $productUnit) {
            $unit = ProductUnit::whereKey($productUnit->id)->lockForUpdate()->firstOrFail();

            $isUsed = $this->isUsed($unit);
            if ($isUsed && ($unit->product_id != $data['product_id'] || $unit->unit_id != $data['unit_id'] ||
                $unit->conversion_factor != $data['conversion_factor'] || $unit->is_base_unit != $data['is_base_unit'])) {
                return false;
            }
            if ($unit->is_base_unit && (!$data['is_base_unit'] ||$unit->product_id != $data['product_id'])) {
                return false;
            }

            if ($data['is_base_unit']) {
                ProductUnit::where('product_id', $data['product_id'])->where('id', '!=', $unit->id)->lockForUpdate()->update(['is_base_unit' => false]);
            }

            $unit->update($data);
            return true;
        });

        if (!$updated) {
            return redirect()->route('product-units.index')
            ->with('error','Cannot change a used unit or remove/move the base unit.'
            );
        }

        return redirect()->route('product-units.index')
            ->with('success', 'Product unit updated successfully.');
    }

    public function destroy(ProductUnit $productUnit)
    {
        if ($this->isUsed($productUnit)) {
            return redirect()->route('product-units.index')->with(
                'error',
                'Cannot delete a product unit with previous transactions.'
            );
        }

        if ($productUnit->is_base_unit) {
            return redirect()->route('product-units.index')
            ->with('error', 'Cannot delete the base unit of a product.');
        }

        $productUnit->delete();

        return redirect()->route('product-units.index')
            ->with('success', 'Product unit deleted successfully.');
    }

    private function rules(): array
    {
        return [
            'product_id' => 'required|integer|exists:products,id',
            'unit_id' => 'required|integer|exists:units,id',
            'conversion_factor' => 'required|numeric|gt:0',
            'selling_price' => 'required|numeric|min:0',
            'is_base_unit' => 'required|boolean',
        ];
    }
    private function isUsed(ProductUnit $unit): bool
    {
        return $unit->purchaseItems()->exists() || $unit->saleItems()->exists() || $unit->purchaseReturnItems()->exists()
            || $unit->salesReturnItems()->exists();
    }
}
