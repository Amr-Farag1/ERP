
@extends('dashboard.layouts.app')

@section('title', 'Stock Transfers')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Stock Transfers</h4>
            <p class="text-muted mb-0">Manage transfers between warehouses.</p>
        </div>

        @if(auth()->user()->hasPermission('stock_transfers.create'))
            <a href="{{ route('stock-transfers.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> New Transfer
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Transfers List</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Transfer Number</th>
                        <th>From Warehouse</th>
                        <th>To Warehouse</th>
                        <th>Transfer Date</th>
                        <th>Created By</th>
                        <th>Products Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transfers as $transfer)
                        <tr>
                            <td>{{ $transfers->firstItem() + $loop->index }}</td>

                            <td class="fw-semibold">
                                {{ $transfer->transfer_number }}
                            </td>

                            <td>
                                {{ $transfer->fromWarehouse->name ?? '-' }}
                            </td>

                            <td>
                                {{ $transfer->toWarehouse->name ?? '-' }}
                            </td>

                            <td>{{ $transfer->transfer_date }}</td>

                            <td>
                                {{ $transfer->user->name ?? 'System' }}
                            </td>

                            <td>
                                {{ $transfer->items->count() }}
                            </td>

                            <td>
                                @if(auth()->user()->hasPermission('stock_transfers.view'))
                                    <a href="{{ route('stock-transfers.show', $transfer->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No stock transfers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transfers->hasPages())
            <div class="card-footer bg-white">
                {{ $transfers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
