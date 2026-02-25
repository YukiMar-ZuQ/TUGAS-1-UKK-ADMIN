<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'reviews';
    const UPDATED_AT = null; // Sesuai SQL hanya ada created_at
    protected $fillable = ['user_id', 'order_item_id', 'rating', 'comment'];

    public function user() { return $this->belongsTo(User::class); }
    public function orderItem() { return $this->belongsTo(OrderItem::class); }
}
