<?php

namespace Modules\Lowongan\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Lowongan\Models\Lowongan;

class LowonganDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Web Developer', 'PT Bandung Digital', 'Soreang', 5500000],
            ['Staf Administrasi', 'CV Maju Bersama', 'Baleendah', 3800000],
            ['Operator Produksi', 'PT Tekstil Priangan', 'Majalaya', 3750000],
            ['Desainer Grafis', 'Studio Kreasi Sunda', 'Cileunyi', 4200000],
            ['Kasir', 'Toko Sumber Rejeki', 'Banjaran', 3600000],
            ['Teknisi Jaringan', 'PT Nusa Koneksi', 'Dayeuhkolot', 4800000],
            ['Akuntan', 'Koperasi Sejahtera', 'Ciparay', 4500000],
            ['Marketing', 'PT Kopi Pangalengan', 'Pangalengan', 4000000],
            ['Pemandu Wisata', 'Wisata Ciwidey', 'Ciwidey', null],
            ['Quality Control', 'PT Garmen Lestari', 'Rancaekek', 4100000],
            ['Kurir', 'CV Cepat Kirim', 'Margahayu', 3700000],
            ['Customer Service', 'PT Layanan Prima', 'Katapang', 3900000],
        ];

        foreach ($data as [$posisi, $perusahaan, $lokasi, $gaji]) {
            Lowongan::firstOrCreate(
                ['posisi' => $posisi, 'perusahaan' => $perusahaan],
                [
                    'lokasi_kerja' => $lokasi,
                    'gaji' => $gaji,
                    'deskripsi' => "Dibutuhkan {$posisi} untuk penempatan di {$lokasi}, Kabupaten Bandung.",
                ],
            );
        }
    }
}
