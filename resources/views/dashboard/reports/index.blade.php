
@extends('dashboard.layouts.app')

@section('title', 'Reports')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4>Reports</h4>
        <p class="text-muted mb-0">
            View sales, purchases and expenses reports.
        </p>
    </div>

    {{-- Filters --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Report Filters</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('reports.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Branch</label>

                        <select name="branch_id" class="form-select">
                            <option value="">All Branches</option>

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ ($filters['branch_id'] ?? '') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">From Date</label>

                        <input type="date"
                               name="from_date"
                               class="form-control"
                               value="{{ $filters['from_date'] ?? '' }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">To Date</label>

                        <input type="date"
                               name="to_date"
                               class="form-control"
                               value="{{ $filters['to_date'] ?? '' }}">
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Generate Report
                        </button>

                        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Sales Report --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-cart-check me-2"></i>
                Sales Report
            </h5>
        </div>

        <div class="card-body">

            <div class="row g-3 mb-4">

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Completed Invoices</label>
                        <h4>{{ number_format($salesReport['invoices_count']) }}</h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Total Sales</label>
                        <h4>{{ number_format($totalSales, 2) }}</h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Total Paid</label>
                        <h4 class="text-success">{{ number_format($salesPaid, 2) }}</h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Invoice Balance Before Returns</label>
                        <h4 class="text-danger">{{ number_format($salesRemaining, 2) }}</h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Completed Returns</label>
                        <h4>{{ number_format($salesReport['returns_count']) }}</h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Returned Items Total</label>
                        <h4>{{ number_format($salesReport['returned_items_total'], 2) }}</h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Replacement Items Total</label>
                        <h4>{{ number_format($salesReport['replacement_items_total'], 2) }}</h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Net Sales</label>
                        <h4 class="text-primary">{{ number_format($salesReport['net_sales'], 2) }}</h4>
                    </div>
                </div>

            </div>

            <h6 class="mb-3">Completed Sales Invoices</h6>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Invoice Number</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Warehouse</th>
                            <th>Total</th>
                            <th>Paid Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td>{{ $sales->firstItem() + $loop->index }}</td>
                                <td>{{ $sale->invoice_number }}</td>
                                <td>{{ $sale->sale_date }}</td>
                                <td>{{ $sale->customer->name ?? '-' }}</td>
                                <td>{{ $sale->warehouse->name ?? '-' }}</td>
                                <td>{{ number_format($sale->total, 2) }}</td>
                                <td class="text-success">
                                    {{ number_format($sale->paid_amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    No sales invoices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($sales->hasPages())
                <div class="mt-3">
                    {{ $sales->appends(request()->query())->links() }}
                </div>
            @endif

        </div>
    </div>

    {{-- Purchases Report --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-box-seam me-2"></i>
                Purchases Report
            </h5>
        </div>

        <div class="card-body">

            <div class="row g-3 mb-4">

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Completed Invoices</label>
                        <h4>{{ number_format($purchasesReport['invoices_count']) }}</h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Total Purchases</label>
                        <h4>{{ number_format($totalPurchases, 2) }}</h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Total Paid</label>
                        <h4 class="text-success">{{ number_format($purchasesPaid, 2) }}</h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Invoice Balance Before Returns</label>
                        <h4 class="text-danger">{{ number_format($purchasesRemaining, 2) }}</h4>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Completed Returns</label>
                        <h4>{{ number_format($purchasesReport['returns_count']) }}</h4>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Total Returns</label>
                        <h4>{{ number_format($purchasesReport['total_returns'], 2) }}</h4>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Net Purchases</label>
                        <h4 class="text-primary">{{ number_format($purchasesReport['net_purchases'], 2) }}</h4>
                    </div>
                </div>

            </div>

            <h6 class="mb-3">Completed Purchase Invoices</h6>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Invoice Number</th>
                            <th>Date</th>
                            <th>Supplier</th>
                            <th>Warehouse</th>
                            <th>Total</th>
                            <th>Paid Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($purchases as $purchase)
                            <tr>
                                <td>{{ $purchases->firstItem() + $loop->index }}</td>
                                <td>{{ $purchase->invoice_number }}</td>
                                <td>{{ $purchase->purchase_date }}</td>
                                <td>{{ $purchase->supplier->name ?? '-' }}</td>
                                <td>{{ $purchase->warehouse->name ?? '-' }}</td>
                                <td>{{ number_format($purchase->total, 2) }}</td>
                                <td class="text-success">
                                    {{ number_format($purchase->paid_amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    No purchase invoices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($purchases->hasPages())
                <div class="mt-3">
                    {{ $purchases->appends(request()->query())->links() }}
                </div>
            @endif

        </div>
    </div>

    {{-- Expenses Report --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-wallet2 me-2"></i>
                Expenses Report
            </h5>
        </div>

        <div class="card-body">

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Expenses Count</label>
                        <h4>{{ number_format($expensesReport['expenses_count']) }}</h4>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <label class="text-muted small">Total Expenses</label>
                        <h4 class="text-danger">{{ number_format($totalExpenses, 2) }}</h4>
                    </div>
                </div>

            </div>

            <h6 class="mb-3">Expenses By Category</h6>

            <div class="table-responsive mb-4">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Category</th>
                            <th>Total Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($expensesByCategory as $category)
                            <tr>
                                <td>{{ $category->category }}</td>
                                <td class="fw-semibold">
                                    {{ number_format($category->total, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-3">
                                    No expense categories found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <h6 class="mb-3">Expenses List</h6>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Cashbox</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($expenses as $expense)
                            <tr>
                                <td>{{ $expenses->firstItem() + $loop->index }}</td>
                                <td>{{ $expense->expense_date }}</td>
                                <td>{{ $expense->title }}</td>
                                <td>{{ $expense->category }}</td>
                                <td>{{ $expense->cashbox->name ?? '-' }}</td>
                                <td class="fw-semibold text-danger">
                                    {{ number_format($expense->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">
                                    No expenses found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($expenses->hasPages())
                <div class="mt-3">
                    {{ $expenses->appends(request()->query())->links() }}
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
