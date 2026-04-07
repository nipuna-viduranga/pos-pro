<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Receipt — {{ $sale->invoice_no }}</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Courier New', Courier, monospace;
        font-size: 12px;
        background: #eee;
        padding: 20px;
        display: flex;
        justify-content: center;
    }

    .receipt-wrapper {
        background: #fff;
        width: 300px;
        padding: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .receipt-header { text-align: center; margin-bottom: 12px; }
    .shop-name { font-size: 18px; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; }
    .shop-sub { font-size: 10px; color: #666; margin-top: 2px; }
    .divider { border-top: 1px dashed #999; margin: 8px 0; }
    .double-divider { border-top: 2px solid #000; margin: 8px 0; }

    .info-row { display: flex; justify-content: space-between; font-size: 11px; margin: 2px 0; }
    .info-label { color: #555; }

    table { width: 100%; border-collapse: collapse; margin: 8px 0; }
    th { font-size: 10px; font-weight: bold; text-transform: uppercase; padding: 4px 0; border-bottom: 1px dashed #999; text-align: left; }
    th:last-child, td:last-child { text-align: right; }
    td { font-size: 11px; padding: 4px 0; vertical-align: top; }
    .item-name { font-weight: bold; font-size: 11px; }
    .item-detail { color: #555; font-size: 10px; }

    .totals-section { margin-top: 8px; }
    .total-row { display: flex; justify-content: space-between; font-size: 11px; padding: 1px 0; }
    .grand-row { display: flex; justify-content: space-between; font-size: 15px; font-weight: 900; padding: 4px 0; }
    .change-row { display: flex; justify-content: space-between; font-size: 13px; font-weight: bold; color: #000; }

    .receipt-footer { text-align: center; margin-top: 12px; font-size: 10px; color: #555; }
    .thank-you { font-size: 13px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; }

    .barcode-area { text-align: center; margin: 10px 0; }

    .actions { text-align: center; padding: 20px; }
    .btn { padding: 9px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border: none; margin: 4px; }
    .btn-print { background: #6366f1; color: #fff; }
    .btn-back { background: #e2e8f0; color: #1e293b; }

    @media print {
        body { background: #fff; padding: 0; }
        .receipt-wrapper { box-shadow: none; padding: 0; }
        .actions { display: none; }
    }
</style>
</head>
<body>
<div>
    <div class="actions">
        <button class="btn btn-print" onclick="window.print()">🖨️ Print Receipt</button>
        <a href="{{ route('sales.pdf', $sale) }}" class="btn btn-print">📄 Download PDF</a>
        <a href="{{ route('sales.index') }}" class="btn btn-back">← Back to Sales</a>
    </div>

    <div class="receipt-wrapper">
        <!-- Header -->
        <div class="receipt-header">
            @php
                $shopLogo = \App\Models\Setting::get('shop_logo', null, $sale->branch_id);
                $shopName = \App\Models\Setting::get('shop_name', $sale->branch->name, $sale->branch_id);
                $shopAddress = \App\Models\Setting::get('shop_address', $sale->branch->address, $sale->branch_id);
                $footerMsg = \App\Models\Setting::get('footer_message', 'Please come again. Have a great day!', $sale->branch_id);
            @endphp

            @if($shopLogo)
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset('storage/' . $shopLogo) }}" style="max-width: 100px; height: auto;">
                </div>
            @endif

            <div class="shop-name">{{ $shopName }}</div>
            @if($shopAddress)
                <div class="shop-sub" style="white-space: pre-line;">{{ $shopAddress }}</div>
            @endif
            @if($sale->branch->phone)
                <div class="shop-sub">Tel: {{ $sale->branch->phone }}</div>
            @endif
        </div>

        <div class="divider"></div>

        <div class="info-row"><span class="info-label">Invoice:</span><strong>{{ $sale->invoice_no }}</strong></div>
        <div class="info-row"><span class="info-label">Date:</span><span>{{ $sale->created_at->format('D, M d Y H:i') }}</span></div>
        <div class="info-row"><span class="info-label">Cashier:</span><span>{{ $sale->user->name }}</span></div>
        @if($sale->customer_name)
        <div class="info-row"><span class="info-label">Customer:</span><span>{{ $sale->customer_name }}</span></div>
        @endif
        @if($sale->customer_phone)
        <div class="info-row"><span class="info-label">Phone:</span><span>{{ $sale->customer_phone }}</span></div>
        @endif

        <div class="divider"></div>

        <!-- Items -->
        <table>
            <thead>
                <tr>
                    <th style="width: 45%">Item</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td>
                        <div class="item-name">{{ $item->product->name }}</div>
                        @if($item->discount_amount > 0)
                        <div class="item-detail">Disc: -{{ currency() }}{{ number_format($item->discount_amount, 2) }}</div>
                        @endif
                    </td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td style="text-align: right;">{{ currency() }}{{ number_format($item->unit_price, 2) }}</td>
                    <td style="text-align: right;">{{ currency() }}{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <!-- Totals -->
        <div class="totals-section">
            <div class="total-row"><span>Subtotal</span><span>{{ currency() }}{{ number_format($sale->total_amount, 2) }}</span></div>
            @if($sale->discount_amount > 0)
            <div class="total-row"><span>Discount</span><span>-{{ currency() }}{{ number_format($sale->discount_amount, 2) }}</span></div>
            @endif
            @if($sale->tax_amount > 0)
            <div class="total-row"><span>Tax</span><span>+{{ currency() }}{{ number_format($sale->tax_amount, 2) }}</span></div>
            @endif

            <div class="double-divider"></div>

            <div class="grand-row"><span>TOTAL</span><span>{{ currency() }}{{ number_format($sale->payable_amount, 2) }}</span></div>

            <div class="divider"></div>

            <div class="total-row"><span>Payment ({{ ucfirst($sale->payment_method) }})</span><span>{{ currency() }}{{ number_format($sale->paid_amount, 2) }}</span></div>
            <div class="change-row"><span>Change</span><span>{{ currency() }}{{ number_format($sale->change_amount, 2) }}</span></div>
        </div>

        <div class="divider"></div>

        <!-- Footer -->
        <div class="receipt-footer">
            <div class="thank-you">Thank You!</div>
            <div>{{ $footerMsg }}</div>
            <div style="margin-top: 6px; font-size: 9px; color: #aaa;">Powered by POS Pro - Creativedesigns</div>
        </div>
    </div>
</div>
</body>
</html>
