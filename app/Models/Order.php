<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// app/Models/Order.php
class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','status','total_before_discount','discount_id','discount_amount','total_payable','paid_at','notes'
    ];
    protected $casts = [
        'total_before_discount'=>'decimal:2',
        'discount_amount'=>'decimal:2',
        'total_payable'=>'decimal:2',
        'paid_at'=>'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function menus() {
        return $this->belongsToMany(Menu::class, 'order_items')
            ->withPivot(['quantity','unit_price','line_total'])
            ->withTimestamps();
    }
    public function paymentHistory() { return $this->hasOne(PaymentHistory::class); }
    public function discount() { return $this->belongsTo(Discount::class); }
}
