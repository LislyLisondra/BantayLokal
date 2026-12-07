<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo admin — email: admin@bantaylokal.test / password: password
        User::forceCreate([
            'name'     => 'Admin',
            'username' => 'admin',
            'email'    => 'admin@bantaylokal.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $this->call([
            BarangaySeeder::class,
            ResidentAccountSeeder::class,
            ReliefResourceSeeder::class,
            ResponderSeeder::class,
        ]);
    }
}