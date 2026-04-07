<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['branch_id', 'key', 'value'];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public static function get(string $key, $default = null, ?int $branchId = null)
    {
        $query = static::where('key', $key);
        if ($branchId) {
            $query->where('branch_id', $branchId);
        } else {
            $query->whereNull('branch_id');
        }
        $setting = $query->first();
        return $setting ? $setting->value : $default;
    }

    public static function set(string $key, $value, ?int $branchId = null): void
    {
        static::updateOrCreate(
            ['key' => $key, 'branch_id' => $branchId],
            ['value' => $value]
        );
        
        if ($key === 'currency') {
            \Illuminate\Support\Facades\Cache::forget("currency_symbol_branch_{$branchId}");
        }
    }
}
