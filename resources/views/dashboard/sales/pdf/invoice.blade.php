
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">

    <title>{{ __('sales.invoice_title') }} - {{ $sale->invoice_number }}</title>

    <style>
        @page {
            margin: 28px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
            direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }};
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
            line-height: 1.6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header {
            border-bottom: 3px solid #26364a;
            padding-bottom: 18px;
            margin-bottom: 22px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .brand-title {
            font-size: 25px;
            font-weight: bold;
            color: #26364a;
        }

        .invoice-number {
            color: #777;
            font-size: 12px;
        }

        .invoice-meta {
            text-align: end;
            font-size: 11px;
        }

        .invoice-meta strong {
            color: #26364a;
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            background: #e6f4ec;
            color: #198754;
            border-radius: 4px;
            font-weight: bold;
        }

        .section-title {
            font-size: 15px;
            font-weight: bold;
            color: #26364a;
            margin: 22px 0 10px;
        }

        .info-table {
            margin-bottom: 20px;
        }

        .info-table td {
            width: 50%;
            border: 1px solid #dce1e7;
            padding: 10px;
            vertical-align: middle;
        }

        .info-label {
            font-weight: bold;
            color: #26364a;
        }

        .arabic-value {
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
        }

        .items-table {
            margin-top: 10px;
        }

        .items-table th {
            background: #26364a;
            color: #fff;
            font-weight: bold;
            padding: 11px 7px;
            border: 1px solid #26364a;
            text-align: center;
        }

        .items-table td {
            padding: 9px 7px;
            border: 1px solid #dce1e7;
            vertical-align: middle;
        }

        .items-table tbody tr:nth-child(even) {
            background: #f5f7fa;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: end;
        }

        .number {
            direction: ltr;
            text-align: center;
            white-space: nowrap;
        }

        .summary-wrapper {
            width: 55%;
            margin-top: 22px;
            margin-left: auto;
            margin-right: 0;
        }

        .summary-table td {
            padding: 9px 10px;
            border-bottom: 1px solid #e1e5ea;
        }

        .summary-table .grand-total td {
            background: #26364a;
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            border: none;
        }

        .summary-table .remaining td {
            font-weight: bold;
            color: #b02a37;
        }

        .notes {
            margin-top: 25px;
            padding: 12px;
            border: 1px solid #dce1e7;
            background: #f8f9fb;
        }

        .footer {
            margin-top: 40px;
            padding-top: 12px;
            border-top: 1px solid #dce1e7;
            text-align: center;
            color: #777;
            font-size: 10px;
        }
    </style>
</head>

<body>

    {{-- Header --}}
    <div class="header">
        <table class="header-table">
            <tr>
                <td width="55%">
                    <div class="brand-title">
                        {{ __('sales.invoice_title') }}
                    </div>

                    <div class="invoice-number">
                        {{ $sale->invoice_number }}
                    </div>
                </td>

                <td width="45%" class="invoice-meta">
                    <strong>{{ __('sales.date') }}:</strong>
                    {{ \Illuminate\Support\Carbon::parse($sale->sale_date)->format('Y-m-d') }}
                    <br>

                    <strong>{{ __('sales.status') }}:</strong>
                    <span class="status">
                        {{ __('sales.' . $sale->status) }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    {{-- Invoice Information --}}
    <div class="section-title">
        {{ __('sales.invoice_number') }}
    </div>

    <table class="info-table">
        <tr>
            <td>
                <span class="info-label">{{ __('sales.customer') }}:</span>

                <span class="arabic-value">
                    {{ $sale->customer?->name ?? __('sales.walk_in_customer') }}
                </span>
            </td>

            <td>
                <span class="info-label">{{ __('sales.warehouse') }}:</span>

                <span class="arabic-value">
                    {{ $sale->warehouse->name ?? '-' }}
                </span>
            </td>
        </tr>

        <tr>
            <td>
                <span class="info-label">{{ __('sales.created_by') }}:</span>

                <span class="arabic-value">
                    {{ $sale->user?->name ?? '-' }}
                </span>
            </td>

            <td>
                <span class="info-label">{{ __('sales.date') }}:</span>

                {{ \Illuminate\Support\Carbon::parse($sale->sale_date)->format('Y-m-d') }}
            </td>
        </tr>
    </table>

    {{-- Invoice Items --}}
    <div class="section-title">
        {{ __('sales.items') }}
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="23%">{{ __('sales.product') }}</th>
                <th width="10%">{{ __('sales.unit') }}</th>
                <th width="10%">{{ __('sales.quantity') }}</th>
                <th width="13%">{{ __('sales.unit_price') }}</th>
                <th width="13%">{{ __('sales.unit_cost') }}</th>
                <th width="12%">{{ __('sales.discount') }}</th>
                <th width="14%">{{ __('sales.total') }}</th>
            </tr>
        </thead>

        <tbody>
            @foreach($sale->saleItems as $item)
                <tr>
                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="arabic-value">
                        {{ $item->product->name }}
                    </td>

                    <td class="arabic-value">
                        {{ $item->productUnit->unit->name }}
                    </td>

                    <td class="number">
                        {{ number_format($item->quantity, 3) }}
                    </td>

                    <td class="number">
                        {{ number_format($item->unit_price, 2) }}
                    </td>

                    <td class="number">
                        {{ number_format($item->unit_cost, 2) }}
                    </td>

                    <td class="number">
                        {{ number_format($item->discount, 2) }}
                    </td>

                    <td class="number">
                        {{ number_format($item->total, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Invoice Summary --}}
    <div class="summary-wrapper">
        <table class="summary-table">
            <tr>
                <td>{{ __('sales.subtotal') }}</td>

                <td class="number">
                    {{ number_format($sale->subtotal, 2) }}
                </td>
            </tr>

            <tr>
                <td>{{ __('sales.invoice_discount') }}</td>

                <td class="number">
                    {{ number_format($sale->discount, 2) }}
                </td>
            </tr>

            <tr>
                <td>{{ __('sales.additional_cost') }}</td>

                <td class="number">
                    {{ number_format($sale->additional_cost, 2) }}
                </td>
            </tr>

            <tr class="grand-total">
                <td>{{ __('sales.total') }}</td>

                <td class="number">
                    {{ number_format($sale->total, 2) }}
                </td>
            </tr>

            <tr>
                <td>{{ __('sales.paid_amount') }}</td>

                <td class="number">
                    {{ number_format($sale->paid_amount, 2) }}
                </td>
            </tr>

            <tr class="remaining">
                <td>{{ __('sales.remaining') }}</td>

                <td class="number">
                    {{ number_format($sale->total - $sale->paid_amount, 2) }}
                </td>
            </tr>
        </table>
    </div>

    {{-- Notes --}}
    @if($sale->notes)
        <div class="notes">
            <strong>{{ __('sales.notes') }}:</strong>

            <span class="arabic-value">
                {{ $sale->notes }}
            </span>
        </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        {{ __('sales.thank_you') }}
    </div>

</body>
</html>
