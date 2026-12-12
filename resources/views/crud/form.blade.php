@extends('layout')
@section('isi')
<h1>{{ $row->exists ? 'Ubah' : 'Tambah' }} {{ strtolower($c['label']) }}</h1>
<form class="box" method="post" enctype="multipart/form-data" action="/kelola/{{ $m }}{{ $row->exists ? '/'.$row->id : '' }}">
@csrf @if($row->exists) @method('put') @endif
<div class="grid">
@foreach($c['fields'] as $k => $f)
<label>{{ $f[0] }}{{ str_contains($f[2], 'required') ? ' (wajib)' : '' }}
@php $v = $f[1]==='password' ? '' : old($k, $row->$k); @endphp
@if($f[1]==='select')<select name="{{ $k }}"><option value="">Pilih</option>@foreach($f[3] as $o => $t)<option value="{{ $o }}" @selected((string)$v === (string)$o)>{{ $t }}</option>@endforeach</select>
@elseif($f[1]==='textarea')<textarea name="{{ $k }}" rows="4">{{ $v }}</textarea>
@elseif($f[1]==='checkbox')<br><input type="checkbox" name="{{ $k }}" value="1" @checked($v)> Ya
@elseif($f[1]==='file')<input type="file" name="{{ $k }}">
@else<input type="{{ $f[1] }}" name="{{ $k }}" value="{{ $v }}" @if($k==='ipk') step="0.01" @endif>@endif
@error($k)<small class="err">{{ $message }}</small>@enderror
</label>
@endforeach
</div>
<button>Simpan</button> <a href="/kelola/{{ $m }}">Batal</a>
</form>
@endsection
