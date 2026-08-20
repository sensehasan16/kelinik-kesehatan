<?php

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pasiens = [
            [
                'no_rm' => 'RM-20260001',
                'nama' => 'Andi Pratama',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '1992-05-14',
                'no_telepon' => '081211112222',
                'alamat' => 'Jl. Kebon Jeruk No. 5, Jakarta Barat',
            ],
            [
                'no_rm' => 'RM-20260002',
                'nama' => 'Dewi Lestari',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '1995-11-20',
                'no_telepon' => '081322223333',
                'alamat' => 'Jl. Tebet Raya No. 18, Jakarta Selatan',
            ],
            [
                'no_rm' => 'RM-20260003',
                'nama' => 'Bambang Triyono',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '1980-03-08',
                'no_telepon' => '085633334444',
                'alamat' => 'Jl. Cempaka Putih No. 30, Jakarta Pusat',
            ],
            [
                'no_rm' => 'RM-20260004',
                'nama' => 'Rina Kusumawati',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '1998-08-25',
                'no_telepon' => '087744445555',
                'alamat' => 'Jl. Sunter Indah No. 12, Jakarta Utara',
            ],
            [
                'no_rm' => 'RM-20260005',
                'nama' => 'Rizky Ramadhan',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2015-02-10',
                'no_telepon' => '081255556666',
                'alamat' => 'Jl. Duren Sawit No. 7, Jakarta Timur',
            ],
            [
                'no_rm' => 'RM-20260006',
                'nama' => 'Siti Nurhaliza',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '1990-09-17',
                'no_telepon' => '082166667777',
                'alamat' => 'Jl. Kemang Raya No. 40, Jakarta Selatan',
            ],
            [
                'no_rm' => 'RM-20260007',
                'nama' => 'Fajar Nugraha',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '1987-12-01',
                'no_telepon' => '085777778888',
                'alamat' => 'Jl. Palmerah Barat No. 15, Jakarta Barat',
            ],
            [
                'no_rm' => 'RM-20260008',
                'nama' => 'Nadia Utami',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '2001-04-03',
                'no_telepon' => '081388889999',
                'alamat' => 'Jl. Matraman Raya No. 22, Jakarta Timur',
            ],
        ];

        foreach ($pasiens as $pasien) {
            Pasien::updateOrCreate(
                ['no_rm' => $pasien['no_rm']],
                $pasien
            );
        }
    }
}
