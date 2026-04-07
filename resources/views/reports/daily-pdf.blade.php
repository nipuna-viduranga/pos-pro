<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daily Sales Report - {{ $date }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0 0 5px 0; font-size: 24px; color: #0f172a; }
        .header p { margin: 0; color: #64748b; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background-color: #f8fafc; font-weight: bold; color: #475569; text-transform: uppercase; font-size: 10px; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .summary { float: right; width: 300px; margin-top: 20px; }
        .summary-row { padding: 8px 0; border-bottom: 1px solid #e2e8f0; }
        .summary-row:last-child { border-bottom: none; font-size: 16px; font-weight: bold; color: #0f172a; }
        .clear { clear: both; }
        .footer { position: fixed; bottom: -20px; left: 0; right: 0; text-align: center; font-size: 10px; color: #94a3b8; }
        
        .badge { display: inline-block; padding: 2px 6px; border-radius: 4px; font-size: 9px; font-weight: bold; text-transform: uppercase; background: #e2e8f0; }
        .badge.cash { background: #dcfce7; color: #166534; }
        .badge.card { background: #e0f2fe; color: #075985; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Daily Sales Report</h1>
        <p>Date: {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</p>
        <p>Generated on: {{ now()->format('Y-m-d H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Time</th>
                <th>Branch</th>
                <th>Cashier</th>
                <th>Method</th>
                <th class="text-right">Total ($)</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $grandTotal = 0;
                $totalTax = 0;
                $totalDiscount = 0;
                $cashTotal = 0;
                $cardTotal = 0;
            @endphp
            @foreach($sales as $sale)
                @php 
                    $grandTotal += $sale->payable_amount;
                    $totalTax += $sale->tax_amount;
                    $totalDiscount += $sale->discount_amount;
                    if($sale->payment_method === 'cash') $cashTotal += $sale->payable_amount;
                    if($sale->payment_method === 'card') $cardTotal += $sale->payable_amount;
                @endphp
                <tr>
                    <td class="font-bold">{{ $sale->invoice_no }}</td>
                    <td>{{ $sale->created_at->format('H:i') }}</td>
                    <td>{{ $sale->branch->name }}</td>
                    <td>{{ $sale->user->name }}</td>
                    <td><span class="badge {{ $sale->payment_method }}">{{ $sale->payment_method }}</span></td>
                    <td class="text-right">{{ currency() }}{{ number_format($sale->payable_amount, 2) }}</td>
                </tr>
            @endforeach
            @if($sales->isEmpty())
                <tr>
                    <td colspan="6" style="text-align:center; padding:30px; color:#94a3b8;">No sales recorded on this date.</td>
                </tr>
            @endif
        </tbody>
    </table>

    @if($sales->isNotEmpty())
    <div class="summary">
        <div class="summary-row">
            <span style="display:inline-block; width:150px;">Total Discount:</span>
            <span class="text-right font-bold" style="display:inline-block; width:140px;">{{ currency() }}{{ number_format($totalDiscount, 2) }}</span>
        </div>
        <div class="summary-row">
            <span style="display:inline-block; width:150px;">Total Tax:</span>
            <span class="text-right font-bold" style="display:inline-block; width:140px;">{{ currency() }}{{ number_format($totalTax, 2) }}</span>
        </div>
        <div class="summary-row" style="margin-top: 10px; border-top: 2px solid #cbd5e1;">
            <span style="display:inline-block; width:150px;">Cash Collected:</span>
            <span class="text-right font-bold" style="display:inline-block; width:140px;">{{ currency() }}{{ number_format($cashTotal, 2) }}</span>
        </div>
        <div class="summary-row">
            <span style="display:inline-block; width:150px;">Card Collected:</span>
            <span class="text-right font-bold" style="display:inline-block; width:140px;">{{ currency() }}{{ number_format($cardTotal, 2) }}</span>
        </div>
        <div class="summary-row" style="margin-top: 10px; border-top: 2px solid #0f172a; padding-top:10px;">
            <span style="display:inline-block; width:150px;">Grand Total:</span>
            <span class="text-right font-bold" style="display:inline-block; width:140px;">{{ currency() }}{{ number_format($grandTotal, 2) }}</span>
        </div>
    </div>
    @endif
    
    <div class="clear"></div>

    <div class="footer">
        POS Pro System • Page 1 of 1
    </div>
</body>
</html>
