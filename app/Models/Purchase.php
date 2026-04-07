<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id', 'supplier_id', 'user_id', 'total_amount',
        'status', 'reference_no', 'notes'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public static function generateReferenceNo(): string
    {
        $prefix = 'PO-' . date('Ymd') . '-';
        $last = static::where('reference_no', 'like', $prefix . '%')->latest()->first();
        $nextNum = $last ? (intval(substr($last->reference_no, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}
