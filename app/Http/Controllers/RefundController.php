<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RefundController extends Controller
{
    public function index()
    {
        $refunds = Refund::with('sale', 'user')->latest()->paginate(20);
        return view('refunds.index', compact('refunds'));
    }

    public function create(Request $request)
    {
        $sale = Sale::findOrFail($request->sale_id);
        $sale->load('items.product', 'branch');
        return view('refunds.create', compact('sale'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sale_id'       => 'required|exists:sales,id',
            'reason'        => 'required|string',
            'refund_items'  => 'nullable|array',
            'refund_items.*.sale_item_id' => 'exists:sale_items,id',
            'refund_items.*.quantity'     => 'integer|min:1',
            'full_refund'   => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $sale = Sale::with('items.product')->findOrFail($data['sale_id']);

            $refundAmount = 0;

            if ($request->full_refund) {
                $refundAmount = $sale->payable_amount;
                // Return all items to stock
                foreach ($sale->items as $item) {
                    Product::find($item->product_id)->increment('stock_quantity', $item->quantity);
                    ProductStock::create([
                        'product_id' => $item->product_id,
                        'branch_id'  => $sale->branch_id,
                        'quantity'   => $item->quantity,
                        'type'       => 'in',
                        'reason'     => 'refund',
                        'user_id'    => auth()->id(),
                        'notes'      => "Refund for sale #{$sale->invoice_no}",
                    ]);
                }
            } else {
                foreach ($data['refund_items'] ?? [] as $ri) {
                    $saleItem = SaleItem::find($ri['sale_item_id']);
                    if (!$saleItem) continue;
                    $qty = min($ri['quantity'], $saleItem->quantity);
                    $refundAmount += ($saleItem->unit_price * $qty);
                    Product::find($saleItem->product_id)->increment('stock_quantity', $qty);
                    ProductStock::create([
                        'product_id' => $saleItem->product_id,
                        'branch_id'  => $sale->branch_id,
                        'quantity'   => $qty,
                        'type'       => 'in',
                        'reason'     => 'refund',
                        'user_id'    => auth()->id(),
                        'notes'      => "Partial refund for sale #{$sale->invoice_no}",
                    ]);
                }
            }

            Refund::create([
                'sale_id' => $sale->id,
                'user_id' => auth()->id(),
                'amount'  => $refundAmount,
                'reason'  => $data['reason'],
                'status'  => 'completed',
            ]);

            DB::commit();
            return redirect()->route('sales.show', $sale)->with('success', "Refund of \${$refundAmount} processed successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Refund $refund)
    {
        $refund->load('sale.items.product', 'user');
        return view('refunds.show', compact('refund'));
    }
}
