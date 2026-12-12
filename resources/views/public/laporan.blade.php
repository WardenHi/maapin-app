@extends('layout')
@section('isi')
<h1>Laporan akreditasi {{ $prodi?->nama }}</h1>
<button class="noprint" onclick="print()">Simpan sebagai PDF</button>
<div class="box"><h2>Indikator</h2><table>@foreach($indikator as $n => $v)<tr><td>{{ $n }}</td><td>{{ $v }}</td></tr>@endforeach<tr><td>Kelengkapan bukti</td><td>{{ $persen }}%</td></tr></table></div>
<div class="box"><h2>Tabel dosen (LKPS)</h2><table><tr><th>Nama</th><th>NIDN</th><th>Pendidikan</th><th>Jabatan</th><th>DTPS</th><th>Sertifikasi</th></tr>
@foreach($dosens as $d)<tr><td>{{ $d->nama }}</td><td>{{ $d->nidn }}</td><td>{{ $d->pendidikan }}</td><td>{{ $d->jabatan }}</td><td>{{ $d->dtps ? 'Ya' : 'Tidak' }}</td><td>{{ $d->sertifikasi }}</td></tr>@endforeach</table></div>
<div class="box"><h2>Lampiran bukti (LED)</h2><table><tr><th>Butir</th><th>Dokumen</th></tr>
@foreach($butirs as $b)<tr><td>{{ $b->kode }}: {{ $b->uraian }}</td><td>{{ $bukti->get($b->id)?->pluck('judul')->join(', ') ?? 'Belum ada' }}</td></tr>@endforeach</table></div>
@endsection
