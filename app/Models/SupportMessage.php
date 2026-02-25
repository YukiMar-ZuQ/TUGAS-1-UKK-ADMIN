<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportMessage extends Model
{
    protected $table = 'support_messages';
    const UPDATED_AT = null;
    protected $fillable = ['ticket_id', 'sender_user_id', 'message'];

    public function ticket() { return $this->belongsTo(SupportTicket::class, 'ticket_id'); }
    public function sender() { return $this->belongsTo(User::class, 'sender_user_id'); }
}
