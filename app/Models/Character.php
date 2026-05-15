<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'project_id',
        'name',
        'gender',
        'personality',
        'purpose',
        'image_path',
    ];
}
