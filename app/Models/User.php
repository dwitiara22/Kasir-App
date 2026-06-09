<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nik',
        'no_hp',
        'role',
        'no_loket',
    ];

    protected $hidden = [
        'password',
    ];
}
