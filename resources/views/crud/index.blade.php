@extends('layout')
@section('isi')
<div class="head"><h1>{{ $c['label'] }}</h1><a class="btn" href="/kelola/{{ $m }}/tambah">Tambah data</a></div>
<form class="row filters">
<input name="q" value="{{ $q }}" placeholder="Cari data" aria-label="Cari data">
@foreach($filters as $k => $f)
<select name="f[{{ $k }}]" aria-label="{{ $f[0] }}"><option value="">{{ $f[0] }}: semua</option>
@foreach($f[1]==='checkbox' ? [1=>'Ya', 0=>'Tidak'] : $f[3] as $o => $t)<option value="{{ $o }}" @selected(request("f.$k") === (string)$o)>{{ $t }}</option>@endforeach
</select>
@endforeach
<select name="per" aria-label="Jumlah per halaman">@foreach([10,25,50] as $n)<option value="{{ $n }}" @selected($per===$n)>{{ $n }} per halaman</option>@endforeach</select>
<input type="hidden" name="sort" value="{{ $sort }}"><input type="hidden" name="dir" value="{{ $dir }}">
<button>Terapkan</button><a href="/kelola/{{ $m }}">Atur ulang</a>
</form>
<div class="box"><table>
<thead><tr>
@foreach($c['fields'] as $k => $f) @continue($f[1]==='password')
<th @if($sort===$k) aria-sort="{{ $dir==='asc' ? 'ascending' : 'descending' }}" @endif>
@if($cols->has($k))<a href="{{ request()->fullUrlWithQuery(['sort'=>$k, 'dir'=>$sort===$k && $dir==='asc' ? 'desc' : 'asc', 'page'=>1]) }}">{{ $f[0] }} {{ $sort===$k ? ($dir==='asc' ? '↑' : '↓') : '' }}</a>@else{{ $f[0] }}@endif
</th>
@endforeach
<th>Aksi</th></tr></thead>
<tbody>
@forelse($rows as $row)
<tr>
@foreach($c['fields'] as $k => $f) @continue($f[1]==='password')
<td>
@if($m==='dosen' && $k==='nama')<a href="/profil-dosen/{{ $row->id }}">{{ $row->nama }}</a>
@elseif($m==='dokumen' && $k==='judul')<a href="/dokumen/{{ $row->id }}">{{ $row->judul }}</a>
@elseif($f[1]==='checkbox')<span class="badge {{ $row->$k ? 'ok' : '' }}">{{ $row->$k ? 'Ya' : 'Belum' }}</span>
@elseif($f[1]==='select'){{ $f[3][$row->$k] ?? '-' }}
@elseif($f[1]==='file')@if($row->file)<a href="/unduh/{{ $row->id }}">Unduh</a>@else - @endif
@elseif($f[1]==='url')@if($row->$k)<a href="{{ $row->$k }}" target="_blank" rel="noopener">Buka</a>@else - @endif
@else{{ \Illuminate\Support\Str::limit($row->$k, 60) ?: '-' }}@endif
</td>
@endforeach
<td><div class="row" style="flex-wrap:nowrap"><a href="/kelola/{{ $m }}/{{ $row->id }}/ubah">Ubah</a>
<form method="post" action="/kelola/{{ $m }}/{{ $row->id }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('delete')<button class="red">Hapus</button></form></div></td>
</tr>
@empty
<tr><td colspan="{{ count($c['fields']) + 1 }}">{{ $q !== '' || request('f') ? 'Tidak ada data yang cocok. Coba atur ulang pencarian.' : 'Belum ada data. Pilih Tambah data untuk mengisi.' }}</td></tr>
@endforelse
</tbody></table></div>
{{ $rows->links('pagination') }}
@endsection
