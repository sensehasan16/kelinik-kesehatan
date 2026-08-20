<?php

namespace Database\Seeders;

use App\Models\Dokter;
use Illuminate\Database\Seeder;

class DokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dokters = [
            [
                'nama' => 'dr. Ahmad Subagyo, Sp.PD',
                'spesialisasi' => 'Spesialis Penyakit Dalam',
                'no_telepon' => '081234567890',
                'email' => 'ahmad.subagyo@klinik.com',
                'alamat' => 'Jl. Merdeka No. 12, Jakarta Selatan',
                'status' => 'aktif',
            ],
            [
                'nama' => 'dr. Siti Rahmawati, Sp.A',
                'spesialisasi' => 'Spesialis Anak',
                'no_telepon' => '082198765432',
                'email' => 'siti.rahmawati@klinik.com',
                'alamat' => 'Jl. Mawar No. 45, Jakarta Barat',
                'status' => 'aktif',
            ],
            [
                'nama' => 'drg. Budi Santoso',
                'spesialisasi' => 'Dokter Gigi',
                'no_telepon' => '085711223344',
                'email' => 'budi.santoso@klinik.com',
                'alamat' => 'Jl. Sudirman No. 88, Jakarta Pusat',
                'status' => 'aktif',
            ],
            [
                'nama' => 'dr. Maya Indah, Sp.OG',
                'spesialisasi' => 'Spesialis Kebidanan & Kandungan',
                'no_telepon' => '081399887766',
                'email' => 'maya.indah@klinik.com',
                'alamat' => 'Jl. Gatot Subroto No. 101, Jakarta Selatan',
                'status' => 'aktif',
            ],
            [
                'nama' => 'dr. Hendra Wijaya',
                'spesialisasi' => 'Dokter Umum',
                'no_telepon' => '087855443322',
                'email' => 'hendra.wijaya@klinik.com',
                'alamat' => 'Jl. Anggrek No. 23, Jakarta Timur',
                'status' => 'aktif',
            ],
        ];

        foreach ($dokters as $dokter) {
            Dokter::updateOrCreate(
                ['email' => $dokter['email']],
                $dokter
            );
        }
    }
}
