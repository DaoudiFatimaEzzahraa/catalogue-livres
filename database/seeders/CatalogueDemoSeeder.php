<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CatalogueDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new \RuntimeException('seeder réservé au TP local.');
        }
        $account = [
            'lecteur@example.test' => ['Lecteur', 'reader'],
            'gestionnaire@example.test' => ['Gestionnaire SIIA', 'manager']
        ];

        foreach ($account as $email => [$name, $role]) {
            $user = User::query()->firstOrNew(['email' => $email]);
            $user->name = $name;
            $user->password = Hash::make('Catalogue-SIIA-2026!');
            $user->save();
        }
    }
}
