<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryStudent extends Model
{
    protected $table = 'category2_students';

    protected $fillable = [
        'category_id',
        'student_id'
    ];
}
