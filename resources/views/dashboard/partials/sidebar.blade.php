
<aside class="admin-sidebar" id="admin-sidebar">
    <div class="sidebar-content">
        <nav class="sidebar-nav">
            <ul class="nav flex-column">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>{{ __('common.dashboard') }}</span>
                    </a>
                </li>

                {{-- Inventory Management --}}
                @if(auth()->user()->hasPermission('categories.view') || auth()->user()->hasPermission('brands.view') || auth()->user()->hasPermission('units.view') || auth()->user()->hasPermission('products.view') || auth()->user()->hasPermission('product_units.view') || auth()->user()->hasPermission('warehouses.view') || auth()->user()->hasPermission('warehouse_stocks.view') || auth()->user()->hasPermission('stock_movements.view') || auth()->user()->hasPermission('stock_transfers.view'))
                    <li class="nav-item mt-3">
                        <small class="text-muted px-3 fw-bold">
                            {{ __('common.inventory_management') }}
                        </small>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('categories.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.index') }}">
                            <i class="bi bi-grid"></i>
                            <span>{{ __('common.categories') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('brands.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('brands.index') }}">
                            <i class="bi bi-tag"></i>
                            <span>{{ __('common.brands') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('units.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('units.index') }}">
                            <i class="bi bi-square"></i>
                            <span>{{ __('common.units') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('products.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">
                            <i class="bi bi-box"></i>
                            <span>{{ __('common.products') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('product_units.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('product-units.index') }}">
                            <i class="bi bi-archive"></i>
                            <span>{{ __('common.product_units') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('warehouses.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('warehouses.index') }}">
                            <i class="bi bi-house"></i>
                            <span>{{ __('common.warehouses') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('warehouse_stocks.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('warehouse-stocks.index') }}">
                            <i class="bi bi-hdd"></i>
                            <span>{{ __('common.warehouse_stocks') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('stock_movements.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('stock-movements.index') }}">
                            <i class="bi bi-activity"></i>
                            <span>{{ __('common.stock_movements') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('stock_transfers.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('stock-transfers.index') }}">
                            <i class="bi bi-arrow-repeat"></i>
                            <span>{{ __('common.stock_transfers') }}</span>
                        </a>
                    </li>
                @endif

                {{-- Purchases --}}
                @if(auth()->user()->hasPermission('purchases.view') || auth()->user()->hasPermission('purchase_returns.view') || auth()->user()->hasPermission('suppliers.view') || auth()->user()->hasPermission('supplier_payments.view'))
                    <li class="nav-item mt-3">
                        <small class="text-muted px-3 fw-bold">
                            {{ __('common.purchases') }}
                        </small>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('purchases.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('purchases.index') }}">
                            <i class="bi bi-bag-check"></i>
                            <span>{{ __('common.purchases') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('purchase_returns.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('purchase-returns.index') }}">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            <span>{{ __('common.purchase_returns') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('suppliers.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('suppliers.index') }}">
                            <i class="bi bi-truck"></i>
                            <span>{{ __('common.suppliers') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('supplier_payments.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('supplier-payments.index') }}">
                            <i class="bi bi-currency-dollar"></i>
                            <span>{{ __('common.supplier_payments') }}</span>
                        </a>
                    </li>
                @endif

                {{-- Sales --}}
                @if(auth()->user()->hasPermission('sales.view') || auth()->user()->hasPermission('sales_returns.view') || auth()->user()->hasPermission('customers.view') || auth()->user()->hasPermission('customer_payments.view'))
                    <li class="nav-item mt-3">
                        <small class="text-muted px-3 fw-bold">
                            {{ __('common.sales') }}
                        </small>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('sales.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('sales.index') }}">
                            <i class="bi bi-cart"></i>
                            <span>{{ __('common.sales') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('sales_returns.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('sales-returns.index') }}">
                            <i class="bi bi-arrow-clockwise"></i>
                            <span>{{ __('common.sales_returns') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('customers.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('customers.index') }}">
                            <i class="bi bi-people"></i>
                            <span>{{ __('common.customers') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('customer_payments.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('customer-payments.index') }}">
                            <i class="bi bi-card-text"></i>
                            <span>{{ __('common.customer_payments') }}</span>
                        </a>
                    </li>
                @endif

                {{-- Finance --}}
                @if(auth()->user()->hasPermission('cashboxes.view') || auth()->user()->hasPermission('cash_transactions.view') || auth()->user()->hasPermission('expenses.view'))
                    <li class="nav-item mt-3">
                        <small class="text-muted px-3 fw-bold">
                            {{ __('common.finance') }}
                        </small>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('cashboxes.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cashboxes.index') }}">
                            <i class="bi bi-folder"></i>
                            <span>{{ __('common.cashboxes') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('cash_transactions.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cash-transactions.index') }}">
                            <i class="bi bi-clipboard"></i>
                            <span>{{ __('common.cash_transactions') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('expenses.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('expenses.index') }}">
                            <i class="bi bi-file-text"></i>
                            <span>{{ __('common.expenses') }}</span>
                        </a>
                    </li>
                @endif

                {{-- Reports --}}
                @if(auth()->user()->hasPermission('reports.view'))
                    <li class="nav-item mt-3">
                        <small class="text-muted px-3 fw-bold">
                            {{ __('common.reports') }}
                        </small>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('reports.index') }}">
                            <i class="bi bi-graph-up"></i>
                            <span>{{ __('common.reports') }}</span>
                        </a>
                    </li>
                @endif

                {{-- Administration --}}
                @if(auth()->user()->hasPermission('branches.view') || auth()->user()->hasPermission('users.view') || auth()->user()->hasPermission('roles.view') || auth()->user()->hasPermission('permissions.view'))
                    <li class="nav-item mt-3">
                        <small class="text-muted px-3 fw-bold">
                            {{ __('common.administration') }}
                        </small>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('branches.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('branches.index') }}">
                            <i class="bi bi-share"></i>
                            <span>{{ __('common.branches') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('users.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('users.index') }}">
                            <i class="bi bi-person"></i>
                            <span>{{ __('common.users') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('roles.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('roles.index') }}">
                            <i class="bi bi-person-gear"></i>
                            <span>{{ __('common.roles') }}</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->hasPermission('permissions.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('permissions.index') }}">
                            <i class="bi bi-shield-lock"></i>
                            <span>{{ __('common.permissions') }}</span>
                        </a>
                    </li>
                @endif

            </ul>
        </nav>
    </div>
</aside>
