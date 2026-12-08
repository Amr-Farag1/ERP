<?php

namespace App\Http\Controllers;

use App\Models\SalesReturnItem;
use Illuminate\Http\Request;

class SalesReturnItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = SalesReturnItem::with(['salesReturn', 'saleItem', 'product', 'productUnit'])->latest()->paginate(10);
        return view('dashboard.sales-returns-items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(403, 'Return items are created through SalesReturnService.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(403, 'Return items are created through SalesReturnService.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SalesReturnItem $salesReturnItem)
    {
        $salesReturnItem->load(['salesReturn', 'saleItem', 'product', 'productUnit']);

        return view('dashboard.sales-returns-items.show', compact('salesReturnItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SalesReturnItem $salesReturnItem)
    {
        abort(403, 'Return items cannot be edited.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SalesReturnItem $salesReturnItem)
    {
        abort(403, 'Return items cannot be updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SalesReturnItem $salesReturnItem)
    {
        abort(403, 'Return items cannot be deleted directly.');
    }
}
