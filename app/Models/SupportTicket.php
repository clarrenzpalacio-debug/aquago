<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $fillable = [
        'ticket_code',
        'sender_name',
        'topic',
        'last_message',
        'status',
        'is_urgent',
    ];

    protected function casts(): array
    {
        return [
            'is_urgent' => 'boolean',
        ];
    }
}
