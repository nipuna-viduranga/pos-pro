<?php

namespace App\Http\Controllers;

use App\Models\CashSession;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashSessionController extends Controller
{
    /**
     * Get the effective branch ID for the current user.
     * Returns null if none assigned — the model handles the null case.
     */
    private function getBranchId(): ?int
    {
        $user = auth()->user();
        $branchId = session('active_branch_id', $user->branch_id);
        if (!$branchId) {
            $branchId = \App\Models\Branch::first()?->id;
        }
        return $branchId ? (int) $branchId : null;
    }

    public function start(Request $request)
    {
        $request->validate([
            'opening_balance' => 'required|numeric|min:0',
        ]);

        $user = auth()->user();
        $branchId = $this->getBranchId();

        // Check for existing open session for this user (regardless of branch)
        if (CashSession::activeSession($user->id)) {
            return response()->json(['success' => false, 'message' => 'A session is already active.'], 400);
        }

        $session = CashSession::create([
            'user_id'         => $user->id,
            'branch_id'       => $branchId,
            'opening_balance' => $request->opening_balance,
            'status'          => 'open',
            'opened_at'       => now(),
        ]);

        return response()->json(['success' => true, 'session' => $session]);
    }

    public function end(Request $request)
    {
        $request->validate([
            'closing_balance' => 'required|numeric|min:0',
            'notes'           => 'nullable|string',
        ]);

        $user    = auth()->user();
        $session = CashSession::activeSession($user->id);

        if (!$session) {
            return response()->json(['success' => false, 'message' => 'No active session found.'], 400);
        }

        $totalSales = Sale::where('cash_session_id', $session->id)
            ->where('payment_method', 'cash')
            ->sum('payable_amount');

        $expectedBalance = $session->opening_balance + $totalSales;

        $session->update([
            'closing_balance'  => $request->closing_balance,
            'expected_balance' => $expectedBalance,
            'status'           => 'closed',
            'closed_at'        => now(),
            'notes'            => $request->notes,
        ]);

        return response()->json(['success' => true]);
    }

    public function check()
    {
        $user    = auth()->user();
        $session = CashSession::activeSession($user->id);

        return response()->json([
            'has_active_session' => !!$session,
            'session'            => $session
        ]);
    }

    public function stats()
    {
        $user    = auth()->user();
        $session = CashSession::activeSession($user->id);

        if (!$session) {
            return response()->json(['success' => false, 'message' => 'No active session.'], 404);
        }

        $cashSales = Sale::where('cash_session_id', $session->id)
            ->where('payment_method', 'cash')
            ->sum('payable_amount');

        return response()->json([
            'success'          => true,
            'opening_balance'  => (float) $session->opening_balance,
            'cash_sales'       => (float) $cashSales,
            'expected_balance' => (float) $session->opening_balance + (float) $cashSales,
        ]);
    }
}
