<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PlotTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('plots')->insert([
            [
                'project_id' => 2,
                'title' => '主人公登場',
                'status' => 0,
                'details' => '2ページくらい',
            ],
            [
                'project_id' => 2,
                'title' => '冒険の目的話す',
                'status' => 1,
                'details' => '',
            ],
            [
                'project_id' => 2,
                'title' => '事件発生',
                'status' => 0,
                'details' => '主人公の持ち物が盗まれる',
            ],
            [
                'project_id' => 2,
                'title' => '事件が動く',
                'status' => 2,
                'details' => '真犯人が発覚（宿屋の人）',
            ],
            [
                'project_id' => 2,
                'title' => 'エピローグ',
                'status' => 3,
                'details' => '',
            ],
        ]);
    }
}
