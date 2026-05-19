<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Character extends Model
{
    use SoftDeletes;

    public $timestamps = false;

    protected $fillable = [
        'project_id',
        'name',
        'gender',
        'personality',
        'purpose',
        'image_path',
        'is_archive',
    ];
}
