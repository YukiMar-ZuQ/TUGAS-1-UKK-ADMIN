<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password', 'status_akun'];

    public function profile() { return $this->hasOne(UserProfile::class); }
    public function roles() { return $this->belongsToMany(Role::class, 'user_roles'); }
    public function addresses() { return $this->hasMany(ShippingAddress::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function carts() { return $this->hasMany(Cart::class); }
}
