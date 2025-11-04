<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'course';
    protected $fillable = ['name', 'category','category_key', 'comment', 'num_menber', 'price','description','image'];

}
