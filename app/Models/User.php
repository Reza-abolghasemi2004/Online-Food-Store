<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Model;

// app/Models/User.php
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','phone','password','role'];
    protected $hidden = ['password','remember_token'];

    public function orders() { return $this->hasMany(Order::class); }
    public function comments() { return $this->hasMany(Comment::class); }
    public function surveys() { return $this->hasMany(Survey::class); }
    public function paymentHistories() { return $this->hasMany(PaymentHistory::class); }

    public function isAdmin(): bool { return $this->role === 'admin'; }
}
