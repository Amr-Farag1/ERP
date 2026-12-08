
@extends('dashboard.layouts.app')

@section('title', 'Sales Return Items')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Sales Return Items</h4>
            <p class="text-muted mb-0">View all returned and replacement products.</p>
        </div>

        <a href="{{ route('sales-returns.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Sales Returns
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Return Items</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Return Invoice</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Unit</th>
                        <th>Quantity</th>
                        <th>Condition</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>
                                @if($item->salesReturn)
                                    <a href="{{ route('sales-returns.show', $item->salesReturn) }}">
                                        {{ $item->salesReturn->invoice_number }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $item->product->name ?? '-' }}</td>

                            <td>
                                @if($item->type === 'replacement')
                                    <span class="badge bg-info">Replacement</span>
                                @else
                                    <span class="badge bg-primary">Returned</span>
                                @endif
                            </td>

                            <td>{{ $item->productUnit->unit->name ?? '-' }}</td>

                            <td>{{ number_format($item->quantity, 3) }}</td>

                            <td>
                                @if($item->type === 'replacement')
                                    -
                                @elseif($item->condition === 'good')
                                    <span class="badge bg-success">Good</span>
                                @elseif($item->condition === 'damaged')
                                    <span class="badge bg-warning text-dark">Damaged</span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ number_format($item->unit_price, 2) }}</td>

                            <td>{{ number_format($item->total, 2) }}</td>

                            <td class="text-end">
                                <a href="{{ route('sales-return-items.show', $item) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No sales return items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="card-footer bg-white">
                {{ $items->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
