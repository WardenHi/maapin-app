@extends('layout')
@section('isi')
<h1>Profil dosen</h1>
<form class="row filters"><input name="q" value="{{ $q }}" placeholder="Cari nama dosen" aria-label="Cari nama dosen"><button>Cari</button></form>
<div class="box"><table><tr><th>Nama</th><th>Jabatan</th><th>Pendidikan</th></tr>
@forelse($dosens as $d)<tr><td><a href="/profil-dosen/{{ $d->id }}">{{ $d->nama }}</a></td><td>{{ $d->jabatan ?: '-' }}</td><td>{{ $d->pendidikan }}</td></tr>
@empty <tr><td colspan="3">Tidak ada dosen yang ditemukan.</td></tr>@endforelse</table></div>
{{ $dosens->links('pagination') }}
@endsection
