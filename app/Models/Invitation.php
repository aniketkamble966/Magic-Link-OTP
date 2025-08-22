<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    protected $fillable = [
        'email','first_name','last_name','token','token_expires_at','accepted_at','created_by'
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
        'accepted_at' => 'datetime',
    ];
}
