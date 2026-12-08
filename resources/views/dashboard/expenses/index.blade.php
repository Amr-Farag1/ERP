
@extends('dashboard.layouts.app')

@section('title', 'Expenses')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Expenses</h4>
            <p class="text-muted mb-0">Manage and review store expenses.</p>
        </div>

        @if(auth()->user()->hasPermission('expenses.create'))
            <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Expense
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Filters --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Filters</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('expenses.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Cashbox</label>

                        <select name="cashbox_id" class="form-select">
                            <option value="">All Cashboxes</option>

                            @foreach($cashboxes as $cashbox)
                                <option value="{{ $cashbox->id }}"
                                    {{ request('cashbox_id') == $cashbox->id ? 'selected' : '' }}>
                                    {{ $cashbox->name }} - {{ $cashbox->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">From Date</label>

                        <input type="date"
                               name="from_date"
                               class="form-control"
                               value="{{ request('from_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">To Date</label>

                        <input type="date"
                               name="to_date"
                               class="form-control"
                               value="{{ request('to_date') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>

                        <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Expenses Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Expenses List</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Cashbox</th>
                        <th>Amount</th>
                        <th>Created By</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $expense->id }}</td>

                            <td>{{ $expense->expense_date }}</td>

                            <td>{{ $expense->title }}</td>

                            <td>{{ $expense->category }}</td>

                            <td>{{ $expense->cashbox->name ?? '-' }}</td>

                            <td class="fw-semibold text-danger">
                                {{ number_format($expense->amount, 2) }}
                            </td>

                            <td>{{ $expense->user->name ?? '-' }}</td>

                            <td>
                                @if(auth()->user()->hasPermission('expenses.view'))
                                    <a href="{{ route('expenses.show', $expense) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif

                                @if(auth()->user()->hasPermission('expenses.update'))
                                    <a href="{{ route('expenses.edit', $expense) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endif

                                @if(auth()->user()->hasPermission('expenses.delete'))
                                    <form action="{{ route('expenses.destroy', $expense) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to cancel this expense?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Cancel Expense">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No expenses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($expenses->hasPages())
            <div class="card-footer bg-white">
                {{ $expenses->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
