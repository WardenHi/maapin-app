<?php
namespace Database\Seeders;
use App\Models\{User,Prodi,Butir,Dosen};
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::create(['name'=>'Admin Prodi','email'=>'admin@maapin.test','password'=>'password','role'=>'admin']);
        $d = User::create(['name'=>'Dosen Contoh','email'=>'dosen@maapin.test','password'=>'password','role'=>'dosen']);
        Prodi::create(['nama'=>'Program Studi Contoh','jenjang'=>'S1','akreditasi'=>'Baik Sekali']);
        Dosen::create(['nama'=>$d->name,'nidn'=>'0000000001','pendidikan'=>'S2','dtps'=>true,'user_id'=>$d->id]);
        foreach (['Visi dan misi','Tata kelola','Mahasiswa','Sumber daya manusia'] as $i => $k)
            Butir::create(['kode'=>'C'.($i+1),'periode'=>'2026','kriteria'=>$k,'uraian'=>"Bukti $k"]);
        for ($i = 1; $i <= 34; $i++) \App\Models\Mahasiswa::create(['nama'=>"Mahasiswa Contoh $i", 'nim'=>sprintf('25%05d', $i),
            'angkatan'=>2022 + $i % 4, 'status'=>$i % 7 ? 'Aktif' : 'Lulus', 'ipk'=>3 + ($i % 10) / 10]);
    }
}
