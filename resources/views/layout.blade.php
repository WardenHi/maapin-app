<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>MAAPIN</title>
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;font:15px/1.5 'Source Sans 3',sans-serif;background:#f3f7fc;color:#1d2540;display:flex;min-height:100vh}
aside{width:200px;flex:none;background:#1b2352;padding:16px 10px}aside a,aside button{display:block;width:100%;text-align:left;color:#dbe4ff;background:none;border:0;padding:4px 10px;border-radius:6px;text-decoration:none}
aside a:hover,aside button:hover,aside [aria-current]{background:#34439a;color:#fff}aside .brand{font-size:20px;font-weight:700;color:#fff}aside p{color:#93a0d0;margin:18px 12px 4px;font-size:15px}
body.tutup aside{display:none}.topbar{margin-bottom:14px}
main{flex:1;min-width:0;max-width:1100px;padding:20px 24px}h1{font-size:22px;line-height:1.25;margin:0 0 18px}h2{font-size:17px;margin-top:0}a{color:#23378f}
.box{background:#fff;border:1px solid #d5e0f0;border-radius:10px;padding:14px 16px;margin-bottom:14px;overflow-x:auto}
table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:6px 8px;border-bottom:1px solid #e3eaf5;vertical-align:top}th{white-space:nowrap}th a{text-decoration:none}tbody tr:hover{background:#f3f7fc}
input,select,textarea{font:inherit;padding:5px 8px;border:1px solid #a9bbda;border-radius:6px;width:100%;background:#fff}input[type=checkbox]{width:auto}
button,.btn{font:inherit;background:#23378f;color:#fff;border:0;border-radius:6px;padding:5px 12px;cursor:pointer;text-decoration:none;display:inline-block}.red{background:none;color:#a52c22}
:focus-visible{outline:3px solid #e8a317}.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}.row>input{max-width:280px}.row>select{width:auto;max-width:240px}
.head{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:start}.filters{margin-bottom:16px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;margin-bottom:18px}.grid .box{margin:0}
.err{display:block;color:#a52c22}.badge{background:#fbe4ad;border-radius:20px;padding:1px 10px;white-space:nowrap}.badge.ok{background:#d5efdf}
.pager{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}.pages{display:flex;gap:4px;flex-wrap:wrap}.pages a,.pages span{padding:4px 12px;border-radius:6px;text-decoration:none}.pages [aria-current]{background:#23378f;color:#fff}.off{color:#8791ab}
.strip{display:flex;gap:4px;flex-wrap:wrap}.strip span{flex:1;min-width:40px;text-align:center;padding:8px 4px;background:#fbe4ad;border-radius:4px}.strip .ok{background:#23378f;color:#fff}.big{font-size:40px;font-weight:700;margin:0}
@media(max-width:760px){body{display:block}aside{width:auto}main{padding:18px}}
@media print{aside,.noprint{display:none}body{display:block;background:#fff}.box{border:0;padding:0}}
</style></head><body>
<script>if (innerWidth <= 760 || localStorage.getItem('menu') === 'tutup') document.body.classList.add('tutup');</script>
@php $link = fn($path, $label) => '<a href="/'.$path.'"'.(request()->is($path ?: '/', $path.'/*') ? ' aria-current="page"' : '').'>'.e($label).'</a>'; @endphp
<aside id="menu"><a class="brand" href="/">MAAPIN</a>
{!! $link('dashboard', 'Beranda') !!}{!! $link('bukti', 'Dokumen bukti') !!}{!! $link('profil-dosen', 'Profil dosen') !!}
@auth
@php $profilSaya = \App\Models\Dosen::where('user_id', auth()->id())->first(); @endphp
@if($profilSaya){!! $link('profil-dosen/'.$profilSaya->id, 'Profil saya') !!}@endif
<p>Kelola data</p>
@foreach(config('maapin') as $key => $item) @if(auth()->user()->isAdmin() || !empty($item['own'])){!! $link("kelola/$key", $item['label']) !!}@endif @endforeach
{!! $link('laporan', 'Laporan') !!}
<p>{{ auth()->user()->name }}</p><form method="post" action="/logout">@csrf<button>Keluar</button></form>
@else {!! $link('login', 'Masuk') !!} @endauth
</aside>
<main>
<div class="row topbar noprint"><button type="button" id="toggle" aria-controls="menu">☰ Menu</button>@unless(request()->is('dashboard'))<a href="/dashboard">Kembali ke beranda</a>@endunless</div>
@if(session('ok'))<div class="box" role="status">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="box err" role="alert">{{ $errors->first() }}</div>@endif
@yield('isi')
</main>
<script>
const tombol = document.getElementById('toggle');
const sinkron = () => tombol.setAttribute('aria-expanded', !document.body.classList.contains('tutup'));
tombol.onclick = () => { localStorage.setItem('menu', document.body.classList.toggle('tutup') ? 'tutup' : 'buka'); sinkron(); };
sinkron();
</script></body></html>
