<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>MAAPIN</title>
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;font:16px/1.5 'Source Sans 3',sans-serif;background:#1b2352;color:#1d2540}
.kartu{width:100%;max-width:460px;background:#fff;border-radius:14px;overflow:hidden}
.pita{display:flex;gap:4px;padding:4px;background:#1b2352}.pita i{flex:1;height:10px;background:#23378f}.pita i:nth-child(n+6){background:#e8a317}
.isi{padding:32px}h1{margin:0;font-size:52px;font-weight:800;color:#23378f;letter-spacing:2px;line-height:1.1}
input{display:block;width:100%;font:inherit;padding:8px 10px;margin-bottom:14px;border:1px solid #a9bbda;border-radius:6px}
.btn{display:block;width:100%;font:inherit;font-weight:600;text-align:center;text-decoration:none;padding:10px;margin-top:10px;border:2px solid #23378f;border-radius:8px;background:#23378f;color:#fff;cursor:pointer}
.btn.garis{background:#fff;color:#23378f}a{color:#23378f}.err{color:#a52c22}:focus-visible{outline:3px solid #e8a317;outline-offset:2px}
</style>
</head>
<body>
<main class="kartu">
    <div class="pita" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
    <div class="isi">
        @if($errors->any())<p class="err" role="alert">{{ $errors->first() }}</p>@endif
        @yield('isi')
    </div>
</main>
</body>
</html>
