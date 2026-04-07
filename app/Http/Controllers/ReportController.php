<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesReportExport;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function daily(Request $request)
    {
        $date = $request->date ?? now()->toDateString();
        $user = auth()->user();
        $branchId = session('active_branch_id', $user->branch_id);

        $salesQuery = Sale::whereDate('created_at', $date);
        if (!$user->isAdmin() || $branchId) {
            $salesQuery->where('branch_id', $branchId ?? $user->branch_id);
        }

        $sales = (clone $salesQuery)->with('items.product', 'user')->get();

        $totalRevenue     = (clone $salesQuery)->sum('payable_amount');
        $totalTransactions = (clone $salesQuery)->count();
        $totalDiscount    = (clone $salesQuery)->sum('discount_amount');
        $totalTax         = (clone $salesQuery)->sum('tax_amount');

        // Profit
        $totalProfit = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereDate('sales.created_at', $date)
            ->when(!$user->isAdmin() || $branchId, function($q) use ($user, $branchId) {
                $q->where('sales.branch_id', $branchId ?? $user->branch_id);
            })
            ->selectRaw('SUM((sale_items.unit_price - products.cost_price) * sale_items.quantity) as profit')
            ->value('profit') ?? 0;

        // Top products
        $topProducts = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereDate('sales.created_at', $date)
            ->when(!$user->isAdmin() || $branchId, function($q) use ($user, $branchId) {
                $q->where('sales.branch_id', $branchId ?? $user->branch_id);
            })
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as qty'), DB::raw('SUM(sale_items.subtotal) as revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('qty')
            ->limit(10)
            ->get();

        // Payment method breakdown
        $paymentBreakdown = (clone $salesQuery)
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(payable_amount) as total'))
            ->groupBy('payment_method')
            ->get();

        return view('reports.daily', compact(
            'date', 'sales', 'totalRevenue', 'totalTransactions',
            'totalDiscount', 'totalTax', 'totalProfit', 'topProducts', 'paymentBreakdown'
        ));
    }

    public function profit(Request $request)
    {
        $period = $request->period ?? 'daily';
        $from   = $request->from ?? now()->startOfMonth()->toDateString();
        $to     = $request->to   ?? now()->toDateString();

        $user     = auth()->user();
        $branchId = session('active_branch_id', $user->branch_id);

        $groupBy = match($period) {
            'weekly'  => "YEARWEEK(sales.created_at)",
            'monthly' => "DATE_FORMAT(sales.created_at, '%Y-%m')",
            default   => "DATE(sales.created_at)",
        };

        $label = match($period) {
            'weekly'  => "YEARWEEK(sales.created_at) as period",
            'monthly' => "DATE_FORMAT(sales.created_at, '%Y-%m') as period",
            default   => "DATE(sales.created_at) as period",
        };

        $data = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereBetween(DB::raw('DATE(sales.created_at)'), [$from, $to])
            ->when(!$user->isAdmin() || $branchId, function($q) use ($user, $branchId) {
                $q->where('sales.branch_id', $branchId ?? $user->branch_id);
            })
            ->selectRaw("$label, SUM(sales.payable_amount) as revenue, SUM((sale_items.unit_price - products.cost_price) * sale_items.quantity) as profit, SUM(products.cost_price * sale_items.quantity) as cost")
            ->groupByRaw($groupBy)
            ->orderBy('period')
            ->get();

        return view('reports.profit', compact('data', 'period', 'from', 'to'));
    }

    public function exportPdf(Request $request)
    {
        $date = $request->date ?? now()->toDateString();
        $user = auth()->user();
        $branchId = session('active_branch_id', $user->branch_id);

        $sales = Sale::whereDate('created_at', $date)
            ->when(!$user->isAdmin() || $branchId, fn($q) => $q->where('branch_id', $branchId ?? $user->branch_id))
            ->with('items.product', 'user', 'branch')
            ->get();

        $pdf = Pdf::loadView('reports.daily-pdf', compact('sales', 'date'));
        return $pdf->download("daily-report-{$date}.pdf");
    }
}
