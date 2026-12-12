@extends('layout')
@section('isi')
<p><a href="/profil-dosen">Kembali ke daftar dosen</a></p>
<div class="head"><h1>{{ $dosen->nama }}</h1>@if($penuh)<a class="btn" href="/kelola/dosen/{{ $dosen->id }}/ubah">Ubah profil</a>@endif</div>
<div class="box"><table>
@auth<tr><th>NIDN</th><td>{{ $dosen->nidn }}</td></tr>@endauth
<tr><th>Jabatan</th><td>{{ $dosen->jabatan ?: '-' }}</td></tr>
<tr><th>Pendidikan</th><td>{{ $dosen->pendidikan }}</td></tr>
<tr><th>Dosen tetap prodi</th><td>{{ $dosen->dtps ? 'Ya' : 'Tidak' }}</td></tr>
<tr><th>Sertifikasi</th><td style="white-space:pre-line">{{ $dosen->sertifikasi ?: 'Belum diisi' }}</td></tr>
</table></div>
<div class="box"><h2>Dokumen bukti</h2><table>
@forelse($docs as $d)<tr><td><a href="/dokumen/{{ $d->id }}">{{ $d->judul }}</a></td>
@if($penuh)<td><span class="badge {{ $d->terverifikasi ? 'ok' : '' }}">{{ $d->terverifikasi ? 'Terverifikasi' : 'Menunggu' }}</span></td>@endif
<td>@if($d->file)<a href="/unduh/{{ $d->id }}">Unduh</a> @endif @if($d->tautan)<a href="{{ $d->tautan }}" target="_blank" rel="noopener">Buka tautan</a>@endif</td></tr>
@empty <tr><td>Belum ada dokumen.</td></tr>@endforelse</table></div>
{{ $docs->links('pagination') }}
@endsection
