<?php

namespace Database\Seeders;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** DEMO resident logins, each linked to a registered resident. Password for all: "password". */
class ResidentAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['Maria De Leon', 'maria.deleon@bantaylokal.test'],
            ['Carlo Dalisay', 'carlo.dalisay@bantaylokal.test'],
            ['Jose Edradan', 'jose.edradan@bantaylokal.test'],
        ];

        foreach ($accounts as [$name, $email]) {
            User::forceCreate([
                'name'        => $name,
                'username'    => null,
                'email'       => $email,
                'password'    => Hash::make('password'),
                'role'        => 'resident',
                'resident_id' => Resident::where('full_name', $name)->value('id'),
            ]);
        }
    }
}