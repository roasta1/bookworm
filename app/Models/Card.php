<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'author',
        'title',
        'type',        // 'share' или 'want'
        'status',      // 'pending', 'approved', 'rejected', 'archived'
        'rejection_reason',
    ];

    // Связь: карточка принадлежит пользователю
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}