<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin',
            'password' => 'admin',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Operator',
            'email' => 'operator',
            'password' => 'operator',
            'role' => 'operator',
        ]);

        User::factory()->create([
            'name' => 'Viewer',
            'email' => 'viewer',
            'password' => 'viewer',
            'role' => 'viewer',
        ]);

        $this->call([
            PropertySeeder::class,
            UnitSeeder::class,
            GuestSeeder::class,
            BookingSeeder::class,
            InvoiceSeeder::class,
            PaymentSeeder::class,
            MessageSeeder::class,
        ]);
    }
}
