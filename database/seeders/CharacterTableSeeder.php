<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CharacterTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('characters')->insert([
            [
                'project_id' => 2,
                'name' => '主人公A',
                'gender' => '男',
                'personality' => '吟遊詩人　ナルシスト　27歳',
                'purpose' => '歌が好き',
                'image_path' => 'images/opera_singer_man.png ',
            ],
            [
                'project_id' => 2,
                'name' => 'ヒロインB',
                'gender' => '女',
                'personality' => null,
                'purpose' => null,
                'image_path' => 'images/job_kantokukan_woman.png '
            ],
            [
                'project_id' => 2,
                'name' => '敵C',
                'gender' => 'その他',
                'personality' => null,
                'purpose' => null,
                'image_path' => null,
            ],
        ]);
    }
}
