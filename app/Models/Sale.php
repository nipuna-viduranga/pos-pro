<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id', 'user_id', 'cash_session_id', 'customer_name', 'customer_phone',
        'total_amount', 'discount_amount', 'tax_amount', 'payable_amount',
        'paid_amount', 'change_amount', 'payment_status', 'payment_method',
        'invoice_no', 'notes'
    ];

    public function cashSession()
    {
        return $this->belongsTo(CashSession::class);
    }

    protected $casts = [
        'total_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'payable_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    public static function generateInvoiceNo(): string
    {
        $prefix = 'INV-' . date('Ymd') . '-';
        $last = static::where('invoice_no', 'like', $prefix . '%')->latest()->first();
        $nextNum = $last ? (intval(substr($last->invoice_no, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}
