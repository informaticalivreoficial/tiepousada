<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            ConfigTableSeeder::class,
            TemplateTableSeeder::class,
            UsersTableSeeder::class,                        
            CatPostsTableSeeder::class,
            PostsTableSeeder::class,
            ApartamentoSeeder::class,
        ]);
    }
}
