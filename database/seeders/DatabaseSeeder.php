<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Catégories de base et compte administrateur. Peut être relancé sans risque.
     */
    public function run(): void
    {
        foreach (['Plantes', 'Semences', 'Engrais', 'Outils agricoles', 'Irrigation', 'Fruits et légumes'] as $name) {
            Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        $email = config('services.admin.email');

        if (User::where('email', $email)->exists()) {
            return;
        }

        // Sans ADMIN_PASSWORD dans .env, un mot de passe aléatoire est affiché une seule fois
        $password = config('services.admin.password') ?: Str::password(16);

        User::create([
            'name' => 'Administrateur',
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
        ]);

        $this->command?->info("Administrateur : {$email}");

        if (!config('services.admin.password')) {
            $this->command?->warn("Mot de passe généré : {$password}");
        }
    }
}
