<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('projects')->insert([
            [
                'name' => 'skeb原稿',
                'plot_progress' => 100,
                'name_progress' => 100,
                'draft_progress' => 100,
                'line_progress' => 100,
                'finishing_progress' => 10,
                'total' => 82,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
        DB::table('projects')->insert([
            [
                'name' => '夏コミ原稿',
                'project_limit' => '2026-08-24',
                'memo' => 'エルフェンノーツのマンガ描く。印刷所の締め切りは7/30',
                'plot_progress' => 100,
                'name_progress' => 25,
                'total' => 15,
                'story' => 'リテラの故郷で冒険する話',
                'page' => 24,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }
}
