<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UserAccount extends Authenticatable
{
    use Notifiable;

    protected $table = 'user_account'; 
    protected $guarded = [];
/*
    protected $fillable = [
        'name', 'email', 'password','remember_token',
    ];*/
    protected $fillable = [
        'name',
        'email',
        'password',
        'remember_token',
        'google_id',
        'avatar',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}

