
@extends('dashboard.layouts.app')

@section('title', 'Customer Payments')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Customer Payments</h4>
            <p class="text-muted mb-0">View payments received from customers.</p>
        </div>

        @if(auth()->user()->hasPermission('customer_payments.create'))
            <a href="{{ route('customer-payments.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Register Payment
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Payment Records</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Sale Invoice</th>
                        <th>Customer</th>
                        <th>Payment Date</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Cashbox</th>
                        <th>Received By</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>

                            <td>
                                {{ $payment->sale->invoice_number ?? '-' }}
                            </td>

                            <td>
                                {{ $payment->sale->customer->name ?? 'No Customer' }}
                            </td>

                            <td>
                                {{ $payment->payment_date }}
                            </td>

                            <td class="fw-semibold text-success">
                                {{ number_format($payment->amount, 2) }}
                            </td>

                            <td>
                                {{ ucfirst($payment->payment_method) }}
                            </td>

                            <td>
                                {{ $payment->cashbox->name ?? '-' }}
                            </td>

                            <td>
                                {{ $payment->user->name ?? '-' }}
                            </td>

                            <td class="text-end">
                                @if(auth()->user()->hasPermission('customer_payments.view'))
                                    <a href="{{ route('customer-payments.show', $payment) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No customer payments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="card-footer bg-white">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
