<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// app/Models/Survey.php
class Survey extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','menu_id','rating','title','comment'];

    public function user(){ return $this->belongsTo(User::class); }
    public function menu(){ return $this->belongsTo(Menu::class); }
}
