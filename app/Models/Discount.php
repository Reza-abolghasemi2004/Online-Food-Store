<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// app/Models/Discount.php
class Discount extends Model
{
    use HasFactory;
    protected $fillable = [
        'code','type','value','min_order_total','max_uses','used_count','per_user_limit',
        'is_active','starts_at','expires_at'
    ];
    protected $casts = [
        'value'=>'decimal:2','min_order_total'=>'decimal:2',
        'is_active'=>'boolean','starts_at'=>'datetime','expires_at'=>'datetime'
    ];

    public function scopeActive(Builder $q) { return $q->where('is_active', true); }
    public function scopeValid(Builder $q) {
        $now = now();
        return $q->active()
            ->where(function($qq) use ($now){
                $qq->whereNull('starts_at')->orWhere('starts_at','<=',$now);
            })
            ->where(function($qq) use ($now){
                $qq->whereNull('expires_at')->orWhere('expires_at','>=',$now);
            })
            ->where(function($qq){
                $qq->whereNull('max_uses')->orWhereColumn('used_count','<','max_uses');
            });
    }
}
