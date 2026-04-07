<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('currency')) {
    /**
     * Get the global or branch-specific currency symbol.
     */
    function currency($branchId = null)
    {
        $branchId = $branchId ?? session('active_branch_id') ?? auth()->user()?->branch_id;
        
        $cacheKey = "currency_symbol_branch_{$branchId}";

        return Cache::rememberForever($cacheKey, function () use ($branchId) {
            if ($branchId) {
                return Setting::get('currency', '$', $branchId);
            }
            
            // Fallback for system admin without an active branch
            $defaultSetting = Setting::where('key', 'currency')->first();
            return $defaultSetting ? $defaultSetting->value : '$';
        });
    }
}
