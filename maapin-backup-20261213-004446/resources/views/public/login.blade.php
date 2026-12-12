@extends('layout')
@section('isi')
<form class="box" method="post" action="/login" style="max-width:380px;margin:48px auto">@csrf
<h1>Masuk</h1><label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Kata sandi<input type="password" name="password" required></label><button>Masuk</button></form>
@endsection
