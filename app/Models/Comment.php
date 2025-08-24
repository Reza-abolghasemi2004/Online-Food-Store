<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// app/Models/Comment.php
class Comment extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','menu_id','content','is_approved'];
    protected $casts = ['is_approved'=>'boolean'];

    public function user(){ return $this->belongsTo(User::class); }
    public function menu(){ return $this->belongsTo(Menu::class); }
}
