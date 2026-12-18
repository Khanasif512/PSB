<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Member extends Authenticatable
{
    use Notifiable;

    protected $guard = 'member';

    protected $fillable = [
        
        'login_email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'is_homepage_visible' => 'boolean',
        'homepage_order' => 'integer',
    ];
}
