<html>
<head>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Courier New', monospace; font-size: 11px; width: 226px; }
    .center { text-align: center; }
    .bold { font-weight: bold; }
    .large { font-size: 14px; }
    .xlarge { font-size: 16px; font-weight: 900; }
    .divider { border-top: 1px dashed #000; margin: 5px 0; }
    .row { width: 100%; border-collapse: collapse; margin-bottom: 2px; }
    .row td { vertical-align: top; }
    .row .label { width: 45%; text-align: left; }
    .row .value { width: 55%; text-align: right; }
    table.items { width: 100%; border-collapse: collapse; margin: 5px 0; }
    table.items th { border-bottom: 1px solid #000; padding: 3px 0; font-size: 10px; }
    table.items td { padding: 3px 0; font-size: 9px; }
</style>
</head>
<body>
<div class="center">
    @php
        $shopLogo = \App\Models\Setting::get('shop_logo', null, $sale->branch_id);
        $shopName = \App\Models\Setting::get('shop_name', $sale->branch->name, $sale->branch_id);
        $shopAddress = \App\Models\Setting::get('shop_address', $sale->branch->address, $sale->branch_id);
        $footerMsg = \App\Models\Setting::get('footer_message', 'Thank You! Please come again.', $sale->branch_id);
    @endphp

    @if($shopLogo)
        <div style="margin-bottom: 5px;">
            <img src="{{ public_path('storage/' . $shopLogo) }}" style="max-width: 80px; height: auto;">
        </div>
    @endif

    <div class="xlarge">{{ $shopName }}</div>
    @if($shopAddress)
        <div style="font-size: 9px; white-space: pre-line;">{{ $shopAddress }}</div>
    @endif
    @if($sale->branch->phone)
        <div style="font-size: 9px;">Tel: {{ $sale->branch->phone }}</div>
    @endif
</div>
<div class="divider"></div>

<table class="row">
    <tr><td class="label">Invoice:</td><td class="value bold">{{ $sale->invoice_no }}</td></tr>
    <tr><td class="label">Date:</td><td class="value">{{ $sale->created_at->format('d/m/Y H:i') }}</td></tr>
    <tr><td class="label">Cashier:</td><td class="value">{{ $sale->user->name }}</td></tr>
    @if($sale->customer_name)
    <tr><td class="label">Customer:</td><td class="value">{{ $sale->customer_name }}</td></tr>
    @endif
</table>

<div class="divider"></div>

<table class="items">
    <thead>
        <tr>
            <th style="text-align:left; width: 45%;">Item</th>
            <th style="text-align:center; width: 10%;">Qty</th>
            <th style="text-align:right; width: 22%;">Price</th>
            <th style="text-align:right; width: 23%;">Total</th>
        </tr>
    </thead>
    <tbody>
    @foreach($sale->items as $item)
    <tr>
        <td>{{ Str::limit($item->product->name, 22) }}</td>
        <td style="text-align:center;">{{ $item->quantity }}</td>
        <td style="text-align:right;">{{ currency() }}{{ number_format($item->unit_price, 2) }}</td>
        <td style="text-align:right;">{{ currency() }}{{ number_format($item->subtotal, 2) }}</td>
    </tr>
    @endforeach
    </tbody>
</table>

<div class="divider"></div>

<table class="row">
    <tr><td class="label">Subtotal</td><td class="value">{{ currency() }}{{ number_format($sale->total_amount, 2) }}</td></tr>
    @if($sale->discount_amount > 0)
    <tr><td class="label">Discount</td><td class="value">-{{ currency() }}{{ number_format($sale->discount_amount, 2) }}</td></tr>
    @endif
    @if($sale->tax_amount > 0)
    <tr><td class="label">Tax</td><td class="value">+{{ currency() }}{{ number_format($sale->tax_amount, 2) }}</td></tr>
    @endif
</table>

<div class="divider"></div>

<table class="row">
    <tr><td class="label large bold">TOTAL</td><td class="value xlarge">{{ currency() }}{{ number_format($sale->payable_amount, 2) }}</td></tr>
    <tr><td class="label">Paid ({{ ucfirst($sale->payment_method) }})</td><td class="value">{{ currency() }}{{ number_format($sale->paid_amount, 2) }}</td></tr>
    <tr><td class="label bold">Change</td><td class="value bold">{{ currency() }}{{ number_format($sale->change_amount, 2) }}</td></tr>
</table>

<div class="divider"></div>

<div class="center">
    <div class="bold">Thank You!</div>
    <div style="font-size: 9px;">{{ $footerMsg }}</div>
    <div style="font-size: 8px; margin-top: 4px;">Powered by POS Pro - Creativedesigns</div>
</div>
</body>
</html>
