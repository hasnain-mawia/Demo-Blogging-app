<?php

namespace Database\Seeders;

use App\Models\categories;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = ['Science', 'Sports', 'Entertainment'];

        foreach($categories as $category){
<<<<<<< HEAD
            categories::create([
            'name' =>  $category
=======
        categories::create([
            'name' => $category
>>>>>>> f0211bd3bd2972a7835f57b8cf10cfd96cfffe0d
        ]);
    }
    }
}
