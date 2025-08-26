<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'platform',
        'recipients',
        'content',
        'file_path',
    ];

    protected $casts = [
        'recipients' => 'array', // convierte JSON en array automáticamente
    ];
}
