<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $branchId = session('active_branch_id', $user->branch_id);

        $query = Sale::with('user', 'branch')->latest();

        if (!$user->isAdmin() || $branchId) {
            $query->where('branch_id', $branchId ?? $user->branch_id);
        }

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('invoice_no', 'like', "%{$request->search}%")
                  ->orWhere('customer_name', 'like', "%{$request->search}%");
            });
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->paginate(20)->withQueryString();

        return view('sales.index', compact('sales'));
    }

    public function pos()
    {
        return view('sales.pos');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items'          => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount'   => 'nullable|numeric|min:0',
            'customer_name'  => 'nullable|string|max:191',
            'customer_phone' => 'nullable|string|max:30',
            'discount_amount'=> 'nullable|numeric|min:0',
            'tax_amount'     => 'nullable|numeric|min:0',
            'paid_amount'    => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,mixed',
            'notes'          => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $user     = auth()->user();
            $branchId = session('active_branch_id', $user->branch_id ?? 1);

            // Find active cash session
            $session = \App\Models\CashSession::activeSession($user->id, $branchId);
            if (!$session) {
                return response()->json(['success' => false, 'message' => 'No active cash session found. Please start your shift first.'], 403);
            }

            $totalAmount = 0;
            foreach ($data['items'] as $item) {
                $subtotal = $item['unit_price'] * $item['quantity'];
                $subtotal -= ($item['discount'] ?? 0);
                $totalAmount += $subtotal;
            }

            $discountAmount = $data['discount_amount'] ?? 0;
            $taxAmount      = $data['tax_amount'] ?? 0;
            $payableAmount  = $totalAmount - $discountAmount + $taxAmount;
            $paidAmount     = $data['paid_amount'];
            $changeAmount   = max(0, $paidAmount - $payableAmount);
            $paymentStatus  = $paidAmount >= $payableAmount ? 'paid' : 'partial';

            $sale = Sale::create([
                'branch_id'      => $branchId,
                'user_id'        => $user->id,
                'cash_session_id'=> $session->id,
                'customer_name'  => $data['customer_name'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'total_amount'   => $totalAmount,
                'discount_amount'=> $discountAmount,
                'tax_amount'     => $taxAmount,
                'payable_amount' => $payableAmount,
                'paid_amount'    => $paidAmount,
                'change_amount'  => $changeAmount,
                'payment_status' => $paymentStatus,
                'payment_method' => $data['payment_method'],
                'invoice_no'     => Sale::generateInvoiceNo(),
                'notes'          => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $subtotal = $item['unit_price'] * $item['quantity'];
                $itemDiscount = $item['discount'] ?? 0;

                SaleItem::create([
                    'sale_id'         => $sale->id,
                    'product_id'      => $item['product_id'],
                    'quantity'        => $item['quantity'],
                    'unit_price'      => $item['unit_price'],
                    'subtotal'        => $subtotal - $itemDiscount,
                    'discount_amount' => $itemDiscount,
                    'tax_amount'      => 0,
                ]);

                // Decrement stock
                $product = Product::find($item['product_id']);
                $product->decrement('stock_quantity', $item['quantity']);

                ProductStock::create([
                    'product_id' => $item['product_id'],
                    'branch_id'  => $branchId,
                    'quantity'   => $item['quantity'],
                    'type'       => 'out',
                    'reason'     => 'sale',
                    'user_id'    => $user->id,
                    'notes'      => "Sale #{$sale->invoice_no}",
                ]);
            }

            DB::commit();

            return response()->json([
                'success'    => true,
                'sale_id'    => $sale->id,
                'invoice_no' => $sale->invoice_no,
                'change'     => $changeAmount,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show(Sale $sale)
    {
        $sale->load('items.product', 'user', 'branch', 'refunds');
        return view('sales.show', compact('sale'));
    }

    public function receipt(Sale $sale)
    {
        $sale->load('items.product', 'user', 'branch');
        return view('sales.receipt', compact('sale'));
    }

    public function downloadPdf(Sale $sale)
    {
        $sale->load('items.product', 'user', 'branch');
        $pdf = Pdf::loadView('sales.receipt-pdf', compact('sale'))
            ->setPaper([0, 0, 226.77, 700], 'portrait'); // 80mm width
        return $pdf->download("invoice-{$sale->invoice_no}.pdf");
    }

    public function reprint(Sale $sale)
    {
        $sale->load('items.product', 'user', 'branch');
        return view('sales.receipt', compact('sale'));
    }

    public function receiptJson(Sale $sale)
    {
        $sale->load('items.product', 'user', 'branch');
        
        $shopName = \App\Models\Setting::get('shop_name', $sale->branch->name, $sale->branch_id);
        $shopAddress = \App\Models\Setting::get('shop_address', $sale->branch->address, $sale->branch_id);
        $shopPhone = $sale->branch->phone;

        return response()->json([
            'invoice_no' => $sale->invoice_no,
            'date' => $sale->created_at->format('d/m/Y H:i'),
            'cashier' => $sale->user->name,
            'shop_name' => $shopName,
            'shop_address' => $shopAddress,
            'shop_phone' => $shopPhone,
            'total' => (float) $sale->payable_amount,
            'items' => $sale->items->map(function($item) {
                return [
                    'name' => $item->product->name,
                    'qty' => $item->quantity,
                    'price' => (float) $item->unit_price,
                    'subtotal' => (float) $item->subtotal
                ];
            })
        ]);
    }
}
