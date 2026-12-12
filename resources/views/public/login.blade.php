@extends('polos')
@section('isi')
<h1>MAAPIN</h1>
<p>Masuk untuk mengelola data akreditasi.</p>
<form method="post" action="/login">
    @csrf
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
    <label for="password">Kata sandi</label>
    <input id="password" type="password" name="password" required>
    <button class="btn">Masuk</button>
</form>
<p><a href="/">Kembali ke halaman awal</a> · <a href="/dashboard">Lihat sebagai tamu</a></p>
@endsection
