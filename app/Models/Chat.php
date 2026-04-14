<?php
// app/Models/Chat.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $table = 'chats';

    protected $fillable = [
        'user_id',
        'penjual_id',
        'pesanan_id',
        'last_message_at',
    ];

    protected $casts = [
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
        'last_message_at' => 'datetime',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'ID');
    }

    public function penjual()
    {
        return $this->belongsTo(User::class, 'penjual_id', 'ID');
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'chat_id')->orderBy('created_at', 'asc');
    }

    // latestMessage — dipakai di sidebar chat
    public function latestMessage()
    {
        return $this->hasOne(ChatMessage::class, 'chat_id')->latestOfMany();
    }

    public function lastMessage()
    {
        return $this->hasOne(ChatMessage::class, 'chat_id')->latest();
    }

    public function unreadMessages()
    {
        return $this->hasMany(ChatMessage::class, 'chat_id')
            ->where('is_read', false)
            ->where('sender_id', '!=', auth()->id());
    }

    public function unreadCount($userId = null)
    {
        $uid = $userId ?? auth()->id();
        return $this->hasMany(ChatMessage::class, 'chat_id')
            ->where('is_read', false)
            ->where('sender_id', '!=', $uid)
            ->count();
    }
}