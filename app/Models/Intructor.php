<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intructor extends Model
{
    protected $table = 'intructor';
    protected $fillable = [
        'name',
        'image',
        'category',
        'lesson',
        'num_member',

    ];
}
