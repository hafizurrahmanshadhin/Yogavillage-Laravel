<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatMessage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'receiver_id',
        'sender_id',
        'text',
        'attachment_path',
        'attachment_name',
        'attachment_type',
        'status',
    ];

    protected $hidden = [
        'updated_at',
        'deleted_at',
    ];


    protected function casts(): array {
        return [
            'id'        => 'integer',
            'receiver_id' => 'integer',
            'sender_id' => 'integer',
        ];
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function unread()
    {
        return $this->hasMany(ChatMessage::class, 'sender_id')->where('status', 'sent');
    }
}
