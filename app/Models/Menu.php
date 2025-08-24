<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'price', 'stock',
        'avg_rating', 'is_active', 'image_path'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'avg_rating' => 'float'
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function surveys()
    {
        return $this->hasMany(Survey::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
            ->withPivot(['quantity','unit_price','line_total'])
            ->withTimestamps();
    }
}
