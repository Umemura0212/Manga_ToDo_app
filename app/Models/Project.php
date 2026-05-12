<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    //一括で編集可能にする
    protected $fillable = [
        'name',
        'project_limit',
        'memo',
        'plot_progress',
        'name_progress',
        'draft_progress',
        'line_progress',
        'finishing_progress',
        'story',
        'page',
    ];
}
