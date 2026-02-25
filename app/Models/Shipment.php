<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $table = 'shipments';
    public $timestamps = false;
    protected $fillable = ['order_id', 'courier', 'tracking_number', 'shipments_date', 'estimate', 'shipping_cost', 'status'];

    public function order() { return $this->belongsTo(Order::class); }
}