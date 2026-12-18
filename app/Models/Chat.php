<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'scan_id', 'conversation_id', 'sender', 'message'];

    // Relasi: 1 Chat milik 1 Scan
    public function scan()
    {
        return $this->belongsTo(Scan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}