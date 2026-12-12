<?php
namespace Database\Seeders;

use App\Models\{Butir, Dokumen, Dosen, Mahasiswa, Staf};
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $depan = ['Adi','Budi','Citra','Dewi','Eka','Fajar','Gita','Hadi','Intan','Joko','Kartika','Lukman','Maya'];
        $belakang = ['Pratama','Lestari','Nugraha','Permata','Saputra','Wulandari','Hidayat','Ramadhan','Utami','Firmansyah','Anggraini'];
        $nama = fn ($i) => $depan[$i % count($depan)].' '.$belakang[($i * 3) % count($belakang)];

        for ($i = 1; $i <= 150; $i++) {
            Mahasiswa::firstOrCreate(['nim' => sprintf('99%05d', $i)], [
                'nama' => $nama($i),
                'angkatan' => 2021 + $i % 5,
                'status' => ['Aktif','Aktif','Aktif','Lulus','Cuti'][$i % 5],
                'ipk' => 2.75 + ($i % 26) / 20,
            ]);
        }

        for ($i = 1; $i <= 40; $i++) {
            Dosen::firstOrCreate(['nidn' => sprintf('99%08d', $i)], [
                'nama' => $nama($i + 5),
                'jabatan' => ['Asisten Ahli','Lektor','Lektor Kepala'][$i % 3],
                'pendidikan' => $i % 4 ? 'S2' : 'S3',
                'dtps' => $i % 5 !== 0,
                'sertifikasi' => $i % 3 ? 'Sertifikasi Dosen' : null,
            ]);
        }

        for ($i = 1; $i <= 30; $i++) {
            Staf::firstOrCreate(['nama' => "Staf Contoh $i"], [
                'jabatan' => $i % 2 ? 'Administrasi' : 'Laboran',
                'unit' => $i % 3 ? 'Tata Usaha' : 'Laboratorium',
            ]);
        }

        for ($i = 1; $i <= 30; $i++) {
            Butir::firstOrCreate(['kode' => sprintf('D%02d', $i)], [
                'periode' => '2026',
                'kriteria' => 'Kriteria contoh '.(($i % 6) + 1),
                'uraian' => "Butir contoh nomor $i",
            ]);
        }

        // The last 8 criteria get no evidence, so the dashboard still shows gaps
        $ids = Butir::orderBy('id')->pluck('id')->slice(0, -8)->values();

        for ($i = 1; $i <= 80; $i++) {
            Dokumen::firstOrCreate(['judul' => "Dokumen bukti contoh $i"], [
                'butir_id' => $ids[$i % $ids->count()],
                'tautan' => "https://example.com/dokumen/$i",
                'terverifikasi' => $i % 4 !== 0,
            ]);
        }
    }
}