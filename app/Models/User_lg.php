<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class User_lg extends Authenticatable
{
    use HasApiTokens, Notifiable;
    protected $table = 'user';
    protected $fillable = [
        'id',
        'username',
        'password',
        'email',
        'phone',



    ];
}
