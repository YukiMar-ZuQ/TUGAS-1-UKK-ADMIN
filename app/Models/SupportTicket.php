<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupportTicket extends Model
{
    use SoftDeletes;

    protected $table = 'support_tickets';
    protected $fillable = ['user_id', 'order_id', 'subject', 'status'];

    public function user() { return $this->belongsTo(User::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function messages() { return $this->hasMany(SupportMessage::class, 'ticket_id'); }
}
