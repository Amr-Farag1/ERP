<?php

namespace App\Support;

class Permissions
{
    public const ALL = [

        'products' => [
            'products.view',
            'products.create',
            'products.update',
            'products.delete',
        ],

        'categories' => [
            'categories.view',
            'categories.create',
            'categories.update',
            'categories.delete',
        ],

        'brands' => [
            'brands.view',
            'brands.create',
            'brands.update',
            'brands.delete',
        ],

        'units' => [
            'units.view',
            'units.create',
            'units.update',
            'units.delete',
        ],

        'product_units' => [
            'product_units.view',
            'product_units.create',
            'product_units.update',
            'product_units.delete',
        ],

        'customers' => [
            'customers.view',
            'customers.create',
            'customers.update',
            'customers.delete',
        ],

        'suppliers' => [
            'suppliers.view',
            'suppliers.create',
            'suppliers.update',
            'suppliers.delete',
        ],

        'sales' => [
            'sales.view',
            'sales.create',
            'sales.update',
            'sales.delete',
            'sales.complete',
        ],

        'sales_returns' => [
            'sales_returns.view',
            'sales_returns.create',
            'sales_returns.cancel',
            'sales_returns.settle',
        ],

        'purchases' => [
            'purchases.view',
            'purchases.create',
            'purchases.update',
            'purchases.delete',
            'purchases.receive',
        ],

        'purchase_returns' => [
            'purchase_returns.view',
            'purchase_returns.create',
            'purchase_returns.cancel',
            'purchase_returns.settle',
        ],

        'customer_payments' => [
            'customer_payments.view',
            'customer_payments.create',
        ],

        'supplier_payments' => [
            'supplier_payments.view',
            'supplier_payments.create',
        ],

        'warehouses' => [
            'warehouses.view',
            'warehouses.create',
            'warehouses.update',
            'warehouses.delete',
        ],

        'warehouse_stocks' => [
            'warehouse_stocks.view',
        ],

        'stock_movements' => [
            'stock_movements.view',
            'stock_movements.create',
        ],

        'stock_transfers' => [
            'stock_transfers.view',
            'stock_transfers.create',
        ],

        'branches' => [
            'branches.view',
            'branches.create',
            'branches.update',
            'branches.toggle_status',
        ],

        'expenses' => [
            'expenses.view',
            'expenses.create',
            'expenses.update',
            'expenses.delete',
        ],

        'cashboxes' => [
            'cashboxes.view',
            'cashboxes.create',
            'cashboxes.update',
            'cashboxes.close',
            'cashboxes.activate',
        ],

        'cash_transactions' => [
            'cash_transactions.view',
            'cash_transactions.create',
        ],

        'reports' => [
            'reports.view',
        ],

        'users' => [
            'users.view',
            'users.create',
            'users.update',
            'users.delete',
        ],

        'roles' => [
            'roles.view',
            'roles.create',
            'roles.update',
            'roles.delete',
        ],

        'permissions' => [
            'permissions.view',
            'permissions.create',
            'permissions.update',
            'permissions.delete',
        ],
    ];
}
