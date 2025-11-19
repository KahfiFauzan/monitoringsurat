<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SuratType;
use App\Models\SuratRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DummySuratSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil atau buat satu user warga
        $warga = User::firstOrCreate(
            ['email' => 'warga@example.test'],
            [
                'name' => 'Warga Contoh',
                'password' => 'password123',
                'role' => 'warga',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Pastikan beberapa jenis surat ada
        $types = SuratType::all();
        if ($types->isEmpty()) {
            $types = collect([
                ['name' => 'Surat Keterangan Tidak Mampu (SKTM)', 'code' => 'SKTM'],
                ['name' => 'Surat Keterangan Domisili', 'code' => 'DOMISILI'],
                ['name' => 'Surat Keterangan Kelahiran', 'code' => 'KELAHIRAN'],
                ['name' => 'Surat Keterangan Kematian', 'code' => 'KEMATIAN'],
                ['name' => 'Surat Keterangan Perubahan Data', 'code' => 'PERUBAHAN_DATA'],
            ])->map(function ($t) {
                return SuratType::firstOrCreate(
                    ['code' => $t['code']],
                    ['name' => $t['name']]
                );
            });
        }

        // Hapus dulu surat dummy lama untuk user ini
        SuratRequest::where('user_id', $warga->id)
            ->where('subject', 'like', 'Contoh surat%')
            ->delete();

        $now = now();

        $statuses = [
            'baru',
            'diverifikasi',
            'disetujui',
            'selesai',
            'pending',
        ];

        // Buat data selama 10 hari ke belakang dengan variasi jumlah yang jelas
        for ($i = 0; $i < 10; $i++) {
            // tanggal dibuat mundur dari 9 hari lalu sampai hari ini
            $date = $now->copy()->subDays(9 - $i);

            // jumlah surat di hari itu, pola: 1,5,2,8,3,9,4,6,10,7
            $pattern = [1, 5, 2, 8, 3, 9, 4, 6, 10, 7];
            $countPerDay = $pattern[$i];

            for ($j = 0; $j < $countPerDay; $j++) {
                $status = $statuses[($i + $j) % count($statuses)];
                $type = $types[($i + $j) % $types->count()];

                // sebagian tenggat di masa lalu, sebagian di masa depan
                $deadlineAt = $date->copy()->addDays($i - 4);

                $surat = SuratRequest::create([
                    'user_id' => $warga->id,
                    'surat_type_id' => $type->id,
                    'source_type' => 'internal',
                    'subject' => 'Contoh surat '.$type->code.' #'.($i + 1).'-'.($j + 1),
                    'status' => $status,
                    'applicant_name' => $warga->name,
                    'applicant_nik' => '12345678901234',
                    'applicant_address' => 'Jl. Contoh No. '.($i + 1),
                    'submitted_at' => $date,
                    'deadline_at' => $deadlineAt,
                ]);

                // Set created_at agar grafik per hari menggunakan tanggal yang sama
                $surat->created_at = $date;
                $surat->save();
            }
        }
    }
}
