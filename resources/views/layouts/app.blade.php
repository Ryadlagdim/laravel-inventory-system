<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory System</title>
    <style>
        :root { --bg:#0f111a; --card:#181c2b; --text:#e6e9f0; --muted:#9aa3b2; --accent:#66d9a8; --danger:#ff6b6b; --warn:#ffd166; }
        * { box-sizing: border-box; }
        body { font-family:'Segoe UI',sans-serif; background:var(--bg); color:var(--text); margin:0; }
        main { max-width:1000px; margin:28px auto; padding:0 20px; }
        table { width:100%; border-collapse:collapse; background:var(--card); border-radius:10px; overflow:hidden; }
        th, td { padding:10px 14px; text-align:left; }
        th { background:#20253a; }
        tr:nth-child(even) { background:#1b1f31; }
        input, select { padding:9px 12px; border-radius:8px; border:1px solid #2a3050; background:#12152a; color:var(--text); }
        button { padding:9px 16px; border-radius:8px; border:none; background:var(--accent); color:#0b0d14; font-weight:700; cursor:pointer; }
        button.danger { background:var(--danger); }
        form.inline { display:inline; }
        .form-row { display:flex; gap:10px; flex-wrap:wrap; margin:16px 0 24px; }
        .flash { color:var(--accent); } .errors { color:var(--danger); }
        .low { color:var(--warn); font-weight:700; }
        .banner { background:var(--card); border-left:4px solid var(--warn); padding:12px 18px; border-radius:8px; margin-bottom:18px; }
    
        .tablewrap { overflow-x:auto; -webkit-overflow-scrolling:touch; border-radius:10px; }
        .tablewrap table { min-width:640px; }
        td form.inline { display:inline-flex; gap:6px; align-items:center; margin:2px 0; }
        td { white-space:nowrap; }
        button, input, select { min-height:40px; font-size:16px; }
        .form-row input, .form-row select { flex:1 1 140px; min-width:0; }
        .form-row button { flex:1 1 100%; }
        h1 { font-size:clamp(24px,6vw,32px); }
        @media (min-width:700px) { .form-row button { flex:0 0 auto; } }
        @media (max-width:600px) { main { margin:16px auto; padding:0 14px; } th, td { padding:8px 10px; } }
            .pagination { list-style:none; display:flex; flex-wrap:wrap; gap:6px; padding:0; margin:18px 0; }
        .pagination li > a, .pagination li > span { display:inline-block; min-width:40px; min-height:40px; line-height:40px; text-align:center; padding:0 12px; border-radius:8px; background:var(--card); color:var(--text); text-decoration:none; }
        .pagination li.active > span { background:var(--accent); color:#0b0d14; font-weight:700; }
        .pagination li.disabled > span { color:var(--muted); opacity:.6; }
    </style>
</head>
<body>
<main>
    @if (session('success')) <p class="flash">{{ session('success') }}</p> @endif
    @if ($errors->any())
        <div class="errors">@foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach</div>
    @endif
    @yield('content')
</main>
</body>
</html>
