<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SuratType;
use Illuminate\Support\Facades\Hash;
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
        // User::factory(10)->create();

        $adminEmail = env('ADMIN_EMAIL', 'admin@desa.test');
        $adminPassword = env('ADMIN_PASSWORD', 'password123');

        if (! User::where('email', $adminEmail)->exists()) {
            User::create([
                'name' => 'Admin Desa',
                'email' => $adminEmail,
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }

        $types = [
            ['name' => 'Surat Keterangan Tidak Mampu (SKTM)', 'code' => 'SKTM'],
            ['name' => 'Surat Keterangan Domisili', 'code' => 'DOMISILI'],
            ['name' => 'Surat Keterangan Kelahiran', 'code' => 'KELAHIRAN'],
            ['name' => 'Surat Keterangan Kematian', 'code' => 'KEMATIAN'],
            ['name' => 'Surat Keterangan Perubahan Data', 'code' => 'PERUBAHAN_DATA'],
        ];

        foreach ($types as $type) {
            SuratType::firstOrCreate(
                ['code' => $type['code']],
                ['name' => $type['name']]
            );
        }

        // Seed contoh surat untuk pengujian warga/admin
        $this->call(DummySuratSeeder::class);
    }
}
