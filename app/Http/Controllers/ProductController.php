<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'productUnits.unit']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%");
            });
        }

        foreach (['category_id', 'brand_id'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->$filter);
            }
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();
        $brands = Brand::all();
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $inactiveProducts = Product::where('is_active', false)->count();

        return view('dashboard.products.index', compact('products', 'categories', 'brands',
            'totalProducts', 'activeProducts', 'inactiveProducts'
        ));
    }

    public function create()
    {
        return view('dashboard.products.create', [
            'categories' => Category::all(),
            'brands' => Brand::where('is_active', true)->get(),
            'units' => Unit::where('is_active', true)->get(),
            'isEdit' => false,
            'formUnits' => old('units', [[
                'unit_id' => '',
                'conversion_factor' => '1.000',
                'selling_price' => '',
            ]]),
            'baseUnitIndex' => old('base_unit_index', 0),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'nullable|integer|exists:categories,id',
            'brand_id' => 'nullable|integer|exists:brands,id',
            'name' => 'required|string|unique:products,name|max:100',
            'sku' => 'required|string|unique:products,sku|max:250',
            'description' => 'nullable|string|max:355',
            'purchase_price' => 'nullable|numeric|min:0|decimal:0,3',
            'selling_price' => 'required|numeric|min:0|decimal:0,2',
            'is_active' => 'required|boolean',
            'units' => 'required|array|min:1',
            'units.*.unit_id' => 'required|integer|distinct|exists:units,id',
            'units.*.conversion_factor' => 'required|numeric|gt:0',
            'units.*.selling_price' => 'required|numeric|min:0',
            'base_unit_index' => 'required|integer|min:0',
        ]);

        $units = $data['units'];
        $baseUnitIndex = $data['base_unit_index'];

        if (! isset($units[$baseUnitIndex])) {
            return back()->withErrors(['base_unit_index' => 'Invalid base unit.'])->withInput();
        }
        unset($data['units'], $data['base_unit_index']);
        DB::transaction(function () use ($data, $units, $baseUnitIndex) {
            $product = Product::create($data);

            foreach ($units as $index => $unit) {
                $product->productUnits()->create([
                    'unit_id' => $unit['unit_id'],
                    'conversion_factor' => $unit['conversion_factor'],
                    'selling_price' => $unit['selling_price'],
                    'is_base_unit' => $index == $baseUnitIndex,
                ]);
            }
        });

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'brand', 'productUnits.unit']);

        return view('dashboard.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $formUnits = [];
        $baseUnitIndex = 0;

        foreach ($product->productUnits as $index => $unit) {
            $formUnits[] = [
                'id' => $unit->id,
                'unit_id' => $unit->unit_id,
                'conversion_factor' => $unit->conversion_factor,
                'selling_price' => $unit->selling_price,
            ];

            if ($unit->is_base_unit) {
                $baseUnitIndex = $index;
            }
        }

        return view('dashboard.products.edit', [
            'product' => $product,
            'categories' => Category::all(),
            'brands' => Brand::where('is_active', true)->get(),
            'units' => Unit::where('is_active', true)->get(),
            'isEdit' => true,
            'formUnits' => old('units', $formUnits),
            'baseUnitIndex' => old('base_unit_index', $baseUnitIndex),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => 'nullable|integer|exists:categories,id',
            'brand_id' => 'nullable|integer|exists:brands,id',
            'name' => ['required', 'string', 'max:100', Rule::unique('products', 'name')->ignore($product->id)],
            'sku' => ['required', 'string', 'max:250', Rule::unique('products', 'sku')->ignore($product->id)],
            'description' => 'nullable|string|max:355',
            'purchase_price' => 'nullable|numeric|min:0|decimal:0,3',
            'selling_price' => 'required|numeric|min:0|decimal:0,2',
            'is_active' => 'required|boolean',
            'units' => 'required|array|min:1',
            'units.*.id' => ['nullable', 'integer', 'distinct',
            Rule::exists('product_units', 'id')->where('product_id', $product->id),
            ],
            'units.*.unit_id' => 'required|integer|distinct|exists:units,id',
            'units.*.conversion_factor' => 'required|numeric|gt:0',
            'units.*.selling_price' => 'required|numeric|min:0',
            'base_unit_index' => 'required|integer|min:0',
        ]);

        $units = $data['units'];
        $baseUnitIndex = $data['base_unit_index'];

        if (! isset($units[$baseUnitIndex])) {
            return back()->withErrors(['base_unit_index' => 'Invalid base unit.'])->withInput();
        }
        unset($data['units'], $data['base_unit_index']);

        $updated = DB::transaction(function () use ($data, $units, $baseUnitIndex, $product) {
            $existingUnits = $product->productUnits()->lockForUpdate()->get();
            $submittedIds = [];

            foreach ($units as $unit) {
                if (! empty($unit['id'])) {
                    $submittedIds[] = $unit['id'];
                }
            }

            $unitsToDelete = $existingUnits->whereNotIn('id', $submittedIds);

            foreach ($unitsToDelete as $unit) {
                if (
                    $unit->purchaseItems()->exists() ||
                    $unit->saleItems()->exists() ||
                    $unit->purchaseReturnItems()->exists() ||
                    $unit->salesReturnItems()->exists()
                ) {
                    return false;
                }
            }

            foreach ($units as $index => $unitData) {
                if (empty($unitData['id'])) {
                    continue;
                }

                $existingUnit = $existingUnits->firstWhere('id', $unitData['id']);

                $isUsed = $existingUnit->purchaseItems()->exists()
                    || $existingUnit->saleItems()->exists()
                    || $existingUnit->purchaseReturnItems()->exists()
                    || $existingUnit->salesReturnItems()->exists();

                $structureChanged =
                    $existingUnit->unit_id != $unitData['unit_id'] ||
                    $existingUnit->conversion_factor != $unitData['conversion_factor'] ||
                    (bool) $existingUnit->is_base_unit != ($index == $baseUnitIndex);

                if ($isUsed && $structureChanged) {
                    return false;
                }
            }

            $product->update($data);

            foreach ($units as $index => $unitData) {
                $unitValues = [
                    'unit_id' => $unitData['unit_id'],
                    'conversion_factor' => $unitData['conversion_factor'],
                    'selling_price' => $unitData['selling_price'],
                    'is_base_unit' => $index == $baseUnitIndex,
                ];

                if (! empty($unitData['id'])) {
                    $existingUnits->firstWhere('id', $unitData['id'])->update($unitValues);
                } else {
                    $product->productUnits()->create($unitValues);
                }
            }

            foreach ($unitsToDelete as $unit) {
                $unit->delete();
            }

            return true;
        });

        if (! $updated) {
            return redirect()->route('products.edit', $product)
                ->with('error', 'Cannot change or remove a product unit used in previous transactions.');
        }

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        if (
            $product->purchaseItems()->exists() ||
            $product->saleItems()->exists() ||
            $product->stockMovements()->exists() ||
            $product->warehouseStocks()->exists() ||
            $product->stockTransferItems()->exists() ||
            $product->purchaseReturnItems()->exists() ||
            $product->salesReturnItems()->exists()
        ) {
            return redirect()->route('products.index')
                ->with('error', 'Cannot delete a product that has previous transactions.');
        }

        DB::transaction(function () use ($product) {
            $product->productUnits()->delete();
            $product->delete();
        });

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
