<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'platform',
        'platform_id',
        'username',
        'first_name',
        'last_name',
        'phone',
    ];
}
