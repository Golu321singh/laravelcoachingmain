<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'category2';

    protected $fillable = [
        'file',
        'text',
        'courseid',
        'center_id'
    ];
}
