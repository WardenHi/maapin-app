@extends('layout')
@section('isi')
<h1>Kesiapan akreditasi {{ $prodi?->nama }}</h1>
<p>@if($saya ?? null)<a class="btn" href="/profil-dosen/{{ $saya->id }}">Buka profil saya</a> @elseif(auth()->user()?->role === 'dosen') Akun ini belum punya profil dosen. <a href="/kelola/dosen/tambah">Buat profil</a> @endif <a href="/profil-dosen">Lihat profil dosen</a></p>
<div class="box"><p class="big">{{ $persen }}%</p><p>butir sudah punya bukti terverifikasi. Status saat ini: {{ $prodi?->akreditasi ?? 'belum diisi' }}.</p>
<div class="strip">@foreach($butirs as $b)<span class="{{ $bukti->has($b->id) ? 'ok' : '' }}" title="{{ $b->uraian }}">{{ $b->kode }}</span>@endforeach</div></div>
<div class="box"><h2>Butir yang belum punya bukti</h2>
@forelse($butirs->reject(fn($b) => $bukti->has($b->id)) as $b)<div>{{ $b->kode }}: {{ $b->uraian }}</div>@empty <div>{{ $butirs->count() ? 'Semua butir sudah punya bukti.' : 'Butir akreditasi belum diisi.' }}</div>@endforelse</div>
@endsection
