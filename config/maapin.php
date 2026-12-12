<?php
// field: [label, type, rules, options, admin_only]
return [
 'prodi' => ['label'=>'Program studi','model'=>App\Models\Prodi::class,'fields'=>[
   'nama'=>['Nama','text','required|max:150'], 'jenjang'=>['Jenjang','select','required|in:D3,S1,S2,S3',['D3'=>'D3','S1'=>'S1','S2'=>'S2','S3'=>'S3']],
   'akreditasi'=>['Akreditasi saat ini','text','nullable|max:50']]],
 'butir' => ['label'=>'Butir akreditasi','model'=>App\Models\Butir::class,'fields'=>[
   'kode'=>['Kode','text','required|max:20'], 'periode'=>['Periode','text','required|max:20'], 'kriteria'=>['Kriteria','text','required|max:100'],
   'uraian'=>['Uraian butir','text','required|max:255'], 'target'=>['Target','text','nullable|max:100']]],
 'dosen' => ['label'=>'Dosen','model'=>App\Models\Dosen::class,'own'=>true,'fields'=>[
   'nama'=>['Nama','text','required|max:150'], 'nidn'=>['NIDN','text','required|max:20|unique:dosens,nidn,{id}'], 'jabatan'=>['Jabatan','text','nullable|max:100'],
   'pendidikan'=>['Pendidikan terakhir','text','required|max:100'], 'dtps'=>['Dosen tetap program studi (DTPS)','checkbox','boolean'],
   'sertifikasi'=>['Sertifikasi','textarea','nullable|max:2000'], 'user_id'=>['Akun pengguna','select','nullable|exists:users,id|unique:dosens,user_id,{id}','@users',true]]],
 'staf' => ['label'=>'Tenaga kependidikan','model'=>App\Models\Staf::class,'fields'=>[
   'nama'=>['Nama','text','required|max:150'], 'jabatan'=>['Jabatan','text','required|max:100'], 'unit'=>['Unit kerja','text','required|max:100']]],
 'mahasiswa' => ['label'=>'Mahasiswa','model'=>App\Models\Mahasiswa::class,'fields'=>[
   'nama'=>['Nama','text','required|max:150'], 'nim'=>['NIM','text','required|max:20|unique:mahasiswas,nim,{id}'], 'angkatan'=>['Angkatan','number','required|integer|min:2000|max:2100'],
   'status'=>['Status','select','required|in:Aktif,Cuti,Lulus,Keluar',['Aktif'=>'Aktif','Cuti'=>'Cuti','Lulus'=>'Lulus','Keluar'=>'Keluar']], 'ipk'=>['IPK','number','nullable|numeric|between:0,4']]],
 'dokumen' => ['label'=>'Dokumen bukti','model'=>App\Models\Dokumen::class,'own'=>true,'fields'=>[
   'judul'=>['Judul','text','required|max:200'], 'butir_id'=>['Butir yang dibuktikan','select','required|exists:butirs,id','@butirs'],
   'tautan'=>['Tautan Google Drive atau Google Docs','url','required|url:https|starts_with:https://drive.google.com/,https://docs.google.com/|max:255'],
   'terverifikasi'=>['Sudah diverifikasi','checkbox','boolean',null,true]]],
 'users' => ['label'=>'Akun pengguna','model'=>App\Models\User::class,'fields'=>[
   'name'=>['Nama','text','required|max:150'], 'email'=>['Email','email','required|email|unique:users,email,{id}'],
   'password'=>['Kata sandi (kosongkan jika tetap)','password','nullable|min:8'], 'role'=>['Peran','select','required|in:admin,dosen',['admin'=>'Admin','dosen'=>'Dosen']]]],
];
