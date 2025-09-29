<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $createdAt = fake()->dateTimeBetween('-3 months', '-2 months');

        for ($i = 1; $i <= 10; $i++) {
            $title = 'Category ' . $i;
            $parentId = ($i > 4) ? rand(1, 4) : null;

            $categories[] = [
                'parent_id'   => $parentId,
                'title'       => $title,
                'slug'        => Str::slug($title),
                'created_at'  => $createdAt,
                'updated_at'  => $createdAt,
            ];
        }

        DB::table('blog_categories')->insert($categories);
    }
}
