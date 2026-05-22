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

    public function stageBreakdown(): array
    {
        return [
            ['label' => 'プロット', 'column' => 'plot_progress', 'progress' => (int) $this->plot_progress,],
            ['label' => 'ネーム', 'column' => 'name_progress', 'progress' => (int) $this->name_progress,],
            ['label' => '下書き', 'column' => 'draft_progress', 'progress' => (int) $this->draft_progress,],
            ['label' => '線画', 'column' => 'line_progress', 'progress' => (int) $this->line_progress,],
            ['label' => '仕上げ', 'column' => 'finishing_progress', 'progress' => (int) $this->finishing_progress,],
        ];
    }
}
