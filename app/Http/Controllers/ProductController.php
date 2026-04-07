<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductStock;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('sku', 'like', "%{$request->search}%")
                  ->orWhere('barcode', 'like', "%{$request->search}%");
            });
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->stock_filter === 'low') {
            $query->whereRaw('stock_quantity <= low_stock_threshold');
        } elseif ($request->stock_filter === 'out') {
            $query->where('stock_quantity', 0);
        }

        $products = $query->latest()->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:191',
            'category_id'        => 'required|exists:categories,id',
            'sku'                => 'nullable|string|max:100|unique:products',
            'barcode'            => 'nullable|string|max:100|unique:products',
            'description'        => 'nullable|string',
            'cost_price'         => 'required|numeric|min:0',
            'selling_price'      => 'required|numeric|min:0',
            'stock_quantity'     => 'required|integer|min:0',
            'low_stock_threshold'=> 'required|integer|min:0',
            'is_active'          => 'boolean',
        ]);

        if (!isset($data['sku']) || !$data['sku']) {
            $data['sku'] = 'SKU-' . strtoupper(Str::random(8));
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        // Log initial stock if > 0
        if ($product->stock_quantity > 0) {
            ProductStock::create([
                'product_id' => $product->id,
                'branch_id'  => auth()->user()->branch_id ?? 1,
                'quantity'   => $product->stock_quantity,
                'type'       => 'in',
                'reason'     => 'initial',
                'user_id'    => auth()->id(),
                'notes'      => 'Initial stock at product creation',
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load('category', 'stockMovements.user', 'stockMovements.branch');
        $stockHistory = $product->stockMovements()->with('user', 'branch')->latest()->paginate(15);
        return view('products.show', compact('product', 'stockHistory'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:191',
            'category_id'        => 'required|exists:categories,id',
            'sku'                => 'nullable|string|max:100|unique:products,sku,'.$product->id,
            'barcode'            => 'nullable|string|max:100|unique:products,barcode,'.$product->id,
            'description'        => 'nullable|string',
            'cost_price'         => 'required|numeric|min:0',
            'selling_price'      => 'required|numeric|min:0',
            'stock_quantity'     => 'required|integer|min:0',
            'low_stock_threshold'=> 'required|integer|min:0',
            'is_active'          => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.show', $product)->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }

    public function adjustStock(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'required|integer',
            'type'     => 'required|in:in,out,adjustment',
            'notes'    => 'nullable|string',
        ]);

        $branchId = session('active_branch_id', auth()->user()->branch_id ?? 1);

        if ($data['type'] === 'out' && $product->stock_quantity < abs($data['quantity'])) {
            return back()->withErrors(['quantity' => 'Insufficient stock available.']);
        }

        ProductStock::create([
            'product_id' => $product->id,
            'branch_id'  => $branchId,
            'quantity'   => $data['quantity'],
            'type'       => $data['type'],
            'reason'     => 'manual',
            'user_id'    => auth()->id(),
            'notes'      => $data['notes'] ?? null,
        ]);

        if ($data['type'] === 'in') {
            $product->increment('stock_quantity', $data['quantity']);
        } elseif ($data['type'] === 'out') {
            $product->decrement('stock_quantity', abs($data['quantity']));
        } else {
            $product->update(['stock_quantity' => $data['quantity']]);
        }

        return back()->with('success', 'Stock adjusted successfully.');
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $products = Product::where('is_active', true)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('sku', 'like', "%{$query}%")
                  ->orWhere('barcode', '=', $query);
            })
            ->with('category')
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    public function barcode(Product $product)
    {
        return view('products.barcode', compact('product'));
    }
}
