<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CalorieCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('physical_categories')->insert([
            [
                'id'                => 1,
                'physical_cateid'   => 200,
                'physical_catename' => '歩行時間',
            ],
            [
                'id'                => 2,
                'physical_cateid'   => 201,
                'physical_catename' => '歩数',
            ],
            [
                'id'                => 3,
                'physical_cateid'   => 202,
                'physical_catename' => '歩行距離',
            ],
            [
                'id'                => 4,
                'physical_cateid'   => 203,
                'physical_catename' => '確定体重',
            ],
            [
                'id'                => 5,
                'physical_cateid'   => 204,
                'physical_catename' => '確定熱量',
            ],
            [
                'id'                => 6,
                'physical_cateid'   => 205,
                'physical_catename' => 'ステッパー',
            ],
        ]);
    }
}
