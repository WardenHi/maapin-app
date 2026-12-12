@extends('layout')
@section('isi')
<div class="head"><h1>{{ $dokumen->judul }}</h1>@if($kelola)<a class="btn" href="/kelola/dokumen/{{ $dokumen->id }}/ubah">Ubah dokumen</a>@endif</div>
<p>@if($dokumen->tautan)<a href="{{ $dokumen->tautan }}" target="_blank" rel="noopener">Buka di tab baru</a>@endif @if($dokumen->file) <a href="/unduh/{{ $dokumen->id }}">Unduh berkas lama</a>@endif</p>
@if($dokumen->previewUrl())
<iframe class="box" src="{{ $dokumen->previewUrl() }}" title="Pratinjau {{ $dokumen->judul }}" style="width:100%;height:75vh;padding:0" allowfullscreen></iframe>
<p>Pratinjau kosong atau meminta akses? Periksa pengaturan berbagi file di Google Drive.</p>
@else
<div class="box">Pratinjau tidak tersedia untuk tautan ini. Gunakan tautan di atas.</div>
@endif
@endsection
