<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';
    public $timestamps = false;
    protected $fillable = ['order_id', 'payment_type', 'payment_status', 'payment_date', 'proof'];

    public function order() { return $this->belongsTo(Order::class); }
}
