<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use Illuminate\Database\Seeder;

class PemeriksaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dokters = Dokter::all();
        $pasiens = Pasien::all();

        if ($dokters->isEmpty() || $pasiens->isEmpty()) {
            return;
        }

        $dokterUmum = $dokters->firstWhere('spesialisasi', 'Dokter Umum') ?? $dokters->first();
        $dokterAnak = $dokters->firstWhere('spesialisasi', 'Spesialis Anak') ?? $dokters->first();
        $dokterPenyakitDalam = $dokters->firstWhere('spesialisasi', 'Spesialis Penyakit Dalam') ?? $dokters->first();
        $dokterGigi = $dokters->firstWhere('spesialisasi', 'Dokter Gigi') ?? $dokters->first();
        $dokterKandungan = $dokters->firstWhere('spesialisasi', 'Spesialis Kebidanan & Kandungan') ?? $dokters->first();

        $pasiensMap = $pasiens->keyBy('no_rm');

        $pemeriksaans = [
            [
                'pasien_id' => $pasiensMap['RM-20260001']->id ?? 1,
                'dokter_id' => $dokterUmum->id,
                'tanggal_periksa' => '2026-08-10',
                'keluhan' => 'Demam tinggi selama 3 hari disertai pusing dan lemas.',
                'diagnosa' => 'Febris ec Susp. DHF / Demam Dengue',
                'resep_obat' => 'Paracetamol 500mg (3x1), Vitamin C 500mg (1x1), Oralit (bila perlu)',
                'biaya' => 150000.00,
                'status_periksa' => 'selesai',
            ],
            [
                'pasien_id' => $pasiensMap['RM-20260002']->id ?? 2,
                'dokter_id' => $dokterKandungan->id,
                'tanggal_periksa' => '2026-08-12',
                'keluhan' => 'Kontrol rutin kehamilan usia 24 minggu.',
                'diagnosa' => 'G1P0A0 Hamil 24 Minggu Janin Tunggal Hidup',
                'resep_obat' => 'Asam Folat 1mg (1x1), Kalsium Tablet (1x1), Vitamin Suplemen Besi (1x1)',
                'biaya' => 250000.00,
                'status_periksa' => 'selesai',
            ],
            [
                'pasien_id' => $pasiensMap['RM-20260003']->id ?? 3,
                'dokter_id' => $dokterPenyakitDalam->id,
                'tanggal_periksa' => '2026-08-15',
                'keluhan' => 'Nyeri ulu hati setelah makan, perut terasa kembung dan mual.',
                'diagnosa' => 'Gastritis Akut / Dyspepsia Syndrome',
                'resep_obat' => 'Omeprazole 20mg (2x1 sebelum makan), Sucralfate Syrup 3x1 Cth, Domperidone 10mg (3x1)',
                'biaya' => 200000.00,
                'status_periksa' => 'selesai',
            ],
            [
                'pasien_id' => $pasiensMap['RM-20260004']->id ?? 4,
                'dokter_id' => $dokterGigi->id,
                'tanggal_periksa' => '2026-08-18',
                'keluhan' => 'Sakit gigi geraham kanan bawah saat mengunyah makanan keras.',
                'diagnosa' => 'Karies Gigi Geraham Bawah (Pulpitis Reversibel)',
                'resep_obat' => 'Asam Mefenamat 500mg (3x1 bila nyeri), Amoxicillin 500mg (3x1 habiskan)',
                'biaya' => 175000.00,
                'status_periksa' => 'selesai',
            ],
            [
                'pasien_id' => $pasiensMap['RM-20260005']->id ?? 5,
                'dokter_id' => $dokterAnak->id,
                'tanggal_periksa' => '2026-08-19',
                'keluhan' => 'Batuk berdahak dan pilek sejak 2 hari yang lalu, anak agak rewel.',
                'diagnosa' => 'ISPA (Infeksi Saluran Pernapasan Akut)',
                'resep_obat' => 'Sirup Batuk Pilek Anak (3x1 cth), Paracetamol Sirup 120mg/5ml (3x1 cth bila demam)',
                'biaya' => 130000.00,
                'status_periksa' => 'selesai',
            ],
            [
                'pasien_id' => $pasiensMap['RM-20260006']->id ?? 6,
                'dokter_id' => $dokterUmum->id,
                'tanggal_periksa' => '2026-08-20',
                'keluhan' => 'Pemeriksaan kesehatan rutin (Medical Check Up ringan) dan cek tekanan darah.',
                'diagnosa' => 'Hipertensi Ringan Grade 1 (TD: 140/90 mmHg)',
                'resep_obat' => 'Amlodipine 5mg (1x1 malam hari), Edukasi diet rendah garam',
                'biaya' => 120000.00,
                'status_periksa' => 'selesai',
            ],
            [
                'pasien_id' => $pasiensMap['RM-20260007']->id ?? 7,
                'dokter_id' => $dokterPenyakitDalam->id,
                'tanggal_periksa' => '2026-08-20',
                'keluhan' => 'Badan terasa lemas, sering haus dan buang air kecil di malam hari.',
                'diagnosa' => 'Observasi Diabetes Mellitus Tipe 2 (Gula Darah Sewaktu: 240 mg/dL)',
                'resep_obat' => 'Metformin 500mg (2x1 sesudah makan), Rujukan laboratorium',
                'biaya' => 180000.00,
                'status_periksa' => 'menunggu',
            ],
            [
                'pasien_id' => $pasiensMap['RM-20260008']->id ?? 8,
                'dokter_id' => $dokterGigi->id,
                'tanggal_periksa' => '2026-08-20',
                'keluhan' => 'Konsultasi pembersihan karang gigi (Scaling).',
                'diagnosa' => 'Gingivitis ec Calculi Dentis',
                'resep_obat' => 'Obat kumur Chlorhexidine 0.12%',
                'biaya' => 220000.00,
                'status_periksa' => 'menunggu',
            ],
        ];

        foreach ($pemeriksaans as $pemeriksaan) {
            Pemeriksaan::create($pemeriksaan);
        }
    }
}
