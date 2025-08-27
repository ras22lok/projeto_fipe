<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = new User();
        $user->name = "Admin";
        $user->email = "admin@teste.com";
        $user->password = bcrypt('Abc123456@');
        $user->save();
    }
}
