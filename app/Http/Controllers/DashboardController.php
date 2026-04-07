<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $branchId = session('active_branch_id', $user->branch_id);

        $today = now()->toDateString();
        $thisMonth = now()->format('Y-m');

        // Today's stats
        $todayQuery = Sale::whereDate('created_at', $today);
        if (!$user->isAdmin()) {
            $todayQuery->where('branch_id', $branchId);
        } elseif ($branchId) {
            $todayQuery->where('branch_id', $branchId);
        }

        $todaySales       = (clone $todayQuery)->count();
        $todayRevenue     = (clone $todayQuery)->sum('payable_amount');
        $todayProfit      = $this->calcProfit(clone $todayQuery);
        $todayRefunds     = Refund::whereDate('created_at', $today)->sum('amount');

        // Monthly stats
        $monthQuery = Sale::whereYear('created_at', now()->year)
                          ->whereMonth('created_at', now()->month);
        if (!$user->isAdmin() || $branchId) {
            $monthQuery->where('branch_id', $branchId ?? $user->branch_id);
        }
        $monthRevenue = (clone $monthQuery)->sum('payable_amount');
        $monthProfit  = $this->calcProfit(clone $monthQuery);

        // Low stock
        $lowStockProducts = Product::where('is_active', true)
            ->whereRaw('stock_quantity <= low_stock_threshold')
            ->with('category')
            ->get();

        // Top selling products (this month)
        $topProducts = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereYear('sales.created_at', now()->year)
            ->whereMonth('sales.created_at', now()->month)
            ->when(!$user->isAdmin() || $branchId, function($q) use ($user, $branchId) {
                $q->where('sales.branch_id', $branchId ?? $user->branch_id);
            })
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_qty'), DB::raw('SUM(sale_items.subtotal) as total_revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Daily revenue chart (last 7 days)
        $dailyRevenue = Sale::selectRaw('DATE(created_at) as date, SUM(payable_amount) as total')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->when(!$user->isAdmin() || $branchId, function($q) use ($user, $branchId) {
                $q->where('branch_id', $branchId ?? $user->branch_id);
            })
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get();

        $branches = $user->isAdmin() ? Branch::where('is_active', true)->get() : collect();
        $activeBranchId = $branchId;
        $totalProducts = Product::where('is_active', true)->count();
        $totalBranches = Branch::where('is_active', true)->count();

        return view('dashboard', compact(
            'todaySales', 'todayRevenue', 'todayProfit', 'todayRefunds',
            'monthRevenue', 'monthProfit', 'lowStockProducts', 'topProducts',
            'dailyRevenue', 'branches', 'activeBranchId', 'totalProducts', 'totalBranches'
        ));
    }

    public function switchBranch(Request $request)
    {
        $request->validate(['branch_id' => 'nullable|exists:branches,id']);
        session(['active_branch_id' => $request->branch_id]);
        return redirect()->back()->with('success', 'Branch switched successfully.');
    }

    private function calcProfit($query): float
    {
        $items = DB::table('sale_items')
            ->joinSub($query->select('id'), 'sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->selectRaw('SUM((sale_items.unit_price - products.cost_price) * sale_items.quantity) as profit')
            ->first();
        return (float) ($items->profit ?? 0);
    }
}
