
@extends('dashboard.layouts.app')

@section('title', __('common.dashboard'))

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="mb-4">
        <h4 class="mb-1">{{ __('common.dashboard') }}</h4>
        <p class="text-muted mb-0">{{ __('common.dashboard_overview') }}</p>
    </div>

    {{-- Statistics Cards --}}
    <div class="row g-3 mb-4">

        {{-- Total Sales --}}
        <div class="col-xl-3 col-md-6">
            <a href="{{ route('sales.index') }}" class="text-decoration-none text-reset">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">{{ __('common.total_sales') }}</p>
                                <h4 class="mb-0">{{ number_format($totalSales, 2) }}</h4>
                            </div>

                            <div class="rounded-circle bg-success bg-opacity-10 p-3">
                                <i class="bi bi-cart fs-4 text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Total Purchases --}}
        <div class="col-xl-3 col-md-6">
            <a href="{{ route('purchases.index') }}" class="text-decoration-none text-reset">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">{{ __('common.total_purchases') }}</p>
                                <h4 class="mb-0">{{ number_format($totalPurchases, 2) }}</h4>
                            </div>

                            <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                                <i class="bi bi-bag-check fs-4 text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Total Expenses --}}
        <div class="col-xl-3 col-md-6">
            <a href="{{ route('expenses.index') }}" class="text-decoration-none text-reset">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">{{ __('common.total_expenses') }}</p>
                                <h4 class="mb-0">{{ number_format($totalExpenses, 2) }}</h4>
                            </div>

                            <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                                <i class="bi bi-file-text fs-4 text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Products --}}
        <div class="col-xl-3 col-md-6">
            <a href="{{ route('products.index') }}" class="text-decoration-none text-reset">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">{{ __('common.products') }}</p>
                                <h4 class="mb-0">{{ number_format($productsCount) }}</h4>
                            </div>

                            <div class="rounded-circle bg-info bg-opacity-10 p-3">
                                <i class="bi bi-box fs-4 text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>

    {{-- Out of Stock Alert --}}
    @if($outOfStockProducts > 0)
        <div id="stock-alert"
             class="alert alert-warning d-flex justify-content-between align-items-center mb-4">

            <div>
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>{{ $outOfStockProducts }}</strong>
                {{ __('common.products_out_of_stock') }}
            </div>

            <a href="{{ route('warehouse-stocks.index') }}"
               class="btn btn-sm btn-outline-warning">
                {{ __('common.view_stock') }}
            </a>
        </div>
    @else
        <div id="stock-alert" class="alert alert-success mb-4">
            <i class="bi bi-check-circle me-2"></i>
            {{ __('common.no_out_of_stock') }}
        </div>
    @endif

    {{-- Latest Sales --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
            <div>
                <h5 class="mb-1">{{ __('common.latest_sales') }}</h5>
                <p class="text-muted small mb-0">{{ __('common.last_5_sales') }}</p>
            </div>

            <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-primary">
                {{ __('common.view_all') }}
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>{{ __('common.invoice') }}</th>
                        <th>{{ __('common.customer') }}</th>
                        <th>{{ __('common.warehouse') }}</th>
                        <th>{{ __('common.date') }}</th>
                        <th>{{ __('common.total') }}</th>
                        <th>{{ __('common.status') }}</th>
                        <th>{{ __('common.action') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($latestSales as $sale)
                        <tr>
                            <td>
                                <code>{{ $sale->invoice_number }}</code>
                            </td>

                            <td>
                                {{ $sale->customer->name ?? __('common.walk_in_customer') }}
                            </td>

                            <td>
                                {{ $sale->warehouse->name ?? '-' }}
                            </td>

                            <td>
{{ $sale->sale_date ? \Carbon\Carbon::parse($sale->sale_date)->format('Y-m-d') : '-' }}                            </td>

                            <td class="fw-semibold">
                                {{ number_format($sale->total, 2) }}
                            </td>

                            <td>
                                @if($sale->status === 'completed')
                                    <span class="badge bg-success">{{ __('common.completed') }}</span>
                                @elseif($sale->status === 'cancelled')
                                    <span class="badge bg-danger">{{ __('common.cancelled') }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ __('common.draft') }}</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('sales.show', $sale) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    {{ __('common.view') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                {{ __('common.no_sales_found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    {{-- Latest Purchases --}}
    <div class="card border-0 shadow-sm mb-4">

<div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">            <div>
                <h5 class="mb-1">{{ __('common.latest_purchases') }}</h5>
                <p class="text-muted small mb-0">{{ __('common.last_5_purchases') }}</p>
            </div>

            <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-outline-primary">
                {{ __('common.view_all') }}
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>{{ __('common.invoice') }}</th>
                        <th>{{ __('common.supplier') }}</th>
                        <th>{{ __('common.warehouse') }}</th>
                        <th>{{ __('common.date') }}</th>
                        <th>{{ __('common.total') }}</th>
                        <th>{{ __('common.status') }}</th>
                        <th>{{ __('common.action') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($latestPurchases as $purchase)
                        <tr>
                            <td>
                                <code>{{ $purchase->invoice_number }}</code>
                            </td>

                            <td>
                                {{ $purchase->supplier->name ?? '-' }}
                            </td>

                            <td>
                                {{ $purchase->warehouse->name ?? '-' }}
                            </td>

                            <td>
{{ $sale->sale_date ? \Carbon\Carbon::parse($sale->sale_date)->format('Y-m-d') : '-' }}                            </td>

                            <td class="fw-semibold">
                                {{ number_format($purchase->total, 2) }}
                            </td>

                            <td>
                                @if($purchase->status === 'completed')
                                    <span class="badge bg-success">{{ __('common.completed') }}</span>
                                @elseif($purchase->status === 'cancelled')
                                    <span class="badge bg-danger">{{ __('common.cancelled') }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ __('common.draft') }}</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('purchases.show', $purchase) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    {{ __('common.view') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                {{ __('common.no_purchases_found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>
@endsection

{{-- Stock Alert Auto Hide --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alertMessage = document.getElementById('stock-alert');

        if (!alertMessage) {
            return;
        }

        setTimeout(function () {
            alertMessage.style.transition = 'opacity 0.5s ease';
            alertMessage.style.opacity = '0';

            setTimeout(function () {
                alertMessage.remove();
            }, 500);

        }, 5000);
    });
</script>
@endpush
