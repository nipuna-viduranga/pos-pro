<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Supplier;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('supplier', 'branch', 'user')->latest()->paginate(20);
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products  = Product::where('is_active', true)->orderBy('name')->get();
        $branches  = Branch::where('is_active', true)->get();
        return view('purchases.create', compact('suppliers', 'products', 'branches'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'branch_id'   => 'required|exists:branches,id',
            'notes'       => 'nullable|string',
            'items'       => 'required|array|min:1',
            'items.*.product_id'  => 'required|exists:products,id',
            'items.*.quantity'    => 'required|integer|min:1',
            'items.*.cost_price'  => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            foreach ($data['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['cost_price'];
            }

            $purchase = Purchase::create([
                'branch_id'    => $data['branch_id'],
                'supplier_id'  => $data['supplier_id'],
                'user_id'      => auth()->id(),
                'total_amount' => $totalAmount,
                'status'       => 'received',
                'reference_no' => Purchase::generateReferenceNo(),
                'notes'        => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id'  => $item['product_id'],
                    'quantity'    => $item['quantity'],
                    'cost_price'  => $item['cost_price'],
                    'subtotal'    => $item['quantity'] * $item['cost_price'],
                ]);

                // Add stock
                $product = Product::find($item['product_id']);
                $product->increment('stock_quantity', $item['quantity']);
                // Update cost price
                $product->update(['cost_price' => $item['cost_price']]);

                ProductStock::create([
                    'product_id' => $item['product_id'],
                    'branch_id'  => $data['branch_id'],
                    'quantity'   => $item['quantity'],
                    'type'       => 'in',
                    'reason'     => 'purchase',
                    'user_id'    => auth()->id(),
                    'notes'      => "GRN #{$purchase->reference_no}",
                ]);
            }

            DB::commit();
            return redirect()->route('purchases.show', $purchase)->with('success', 'Purchase order received (GRN) successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('items.product', 'supplier', 'branch', 'user');
        return view('purchases.show', compact('purchase'));
    }
}
