<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plot extends Model
{
    use SoftDeletes;
    public $timestamps = false;
    protected $fillable = [
        'project_id',
        'title',
        'status',
        'details',
    ];
}
