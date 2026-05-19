<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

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
        'total',
    ];

    // ソフトデリート用リレーション設定
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function plots(): HasMany
    {
        return $this->hasMany(Plot::class);
    }

    public function characters(): HasMany
    {
        return $this->hasMany(Character::class);
    }

    public static function booted(): void
    {
        static::deleted(function ($project) {
            $project->tasks()->delete();
            $project->plots()->delete();
            $project->characters()->delete();
        });
    }
}
