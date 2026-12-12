@extends('layout')
@section('isi')
<h1>Dokumen bukti terverifikasi</h1>
<form class="row filters"><input name="q" value="{{ $q }}" placeholder="Cari judul" aria-label="Cari judul">
<select name="butir" aria-label="Butir"><option value="">Semua butir</option>@foreach($butirs as $b)<option value="{{ $b->id }}" @selected(request('butir') == $b->id)>{{ $b->kode }}: {{ $b->kriteria }}</option>@endforeach</select><button>Cari</button></form>
<div class="box"><table><tr><th>Judul</th><th>Kriteria</th><th>Akses</th></tr>
@forelse($docs as $d)<tr><td><a href="/dokumen/{{ $d->id }}">{{ $d->judul }}</a></td><td>{{ $butirs[$d->butir_id]->kriteria ?? '-' }}</td><td>@if($d->file)<a href="/unduh/{{ $d->id }}">Unduh</a> @endif @if($d->tautan)<a href="{{ $d->tautan }}" target="_blank" rel="noopener">Buka tautan</a>@endif</td></tr>
@empty <tr><td colspan="3">Tidak ada dokumen yang ditemukan.</td></tr>@endforelse</table></div>
{{ $docs->links('pagination') }}
@endsection
