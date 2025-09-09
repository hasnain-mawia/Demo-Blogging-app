<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
<<<<<<< HEAD
            'name' => 'Hasnain Mawia',
            'email' => 'hasnainmawia@gmail.com',
            'password' => Hash::make(123456789),
            'is_admin' => 1
        ]);
=======
            'name' => 'Hasnain mawia',
            'email' => 'hasnain@gmail.com',
            'password' => Hash::make(12345678),
            'is_admin' => 1,
        ])
>>>>>>> f0211bd3bd2972a7835f57b8cf10cfd96cfffe0d
    }
}
