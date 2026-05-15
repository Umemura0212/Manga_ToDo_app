<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plot extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'project_id',
        'title',
        'status',
        'details',
    ];
}
