<?php

namespace App\Http\Controllers;

use App\Models\PurchaseReturnItem;
use Illuminate\Http\Request;

class PurchaseReturnItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = PurchaseReturnItem::with([
            'purchaseReturn',
            'product',
            'productUnit.unit',
            'purchaseItem'
        ])->latest()->paginate(10);

        return view('dashboard.purchase-return-items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(403, 'Return items are created through PurchaseReturnService.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(403, 'Return items are created through PurchaseReturnService.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseReturnItem $purchaseReturnItem)
    {
        $purchaseReturnItem->load([
            'purchaseReturn',
            'product',
            'productUnit.unit',
            'purchaseItem'
        ]);

        return view('dashboard.purchase-return-items.show', compact('purchaseReturnItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseReturnItem $purchaseReturnItem)
    {
        abort(403, 'Return items cannot be edited.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseReturnItem $purchaseReturnItem)
    {
        abort(403, 'Return items cannot be updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PurchaseReturnItem $purchaseReturnItem)
    {
        abort(403, 'Return items cannot be deleted directly.');
    }
}
