<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\categories;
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
<<<<<<< HEAD
            UserSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
        ]); 
=======
        CategorySeeder::class,
        tagSeeder::class,
        ]);
>>>>>>> f0211bd3bd2972a7835f57b8cf10cfd96cfffe0d
    }
}
