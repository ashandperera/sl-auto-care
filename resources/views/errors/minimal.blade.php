<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') — S&L Auto Care</title>
    <style>
        :root { --navy:#0d1b3d; --gold:#d4a017; --light:#f7f8fa; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:system-ui,-apple-system,'Segoe UI',sans-serif; background:var(--light); color:#1a1a1a;
               min-height:100vh; display:flex; align-items:center; justify-content:center; padding:1.5rem; }
        .card { background:#fff; border:1px solid #e5e7eb; border-radius:.75rem; padding:2.5rem; max-width:32rem; text-align:center; }
        h1 { color:var(--navy); font-size:2rem; margin:.25rem 0; }
        .code { color:var(--gold); font-weight:700; letter-spacing:.1em; }
        p { color:#4b5563; }
        a.btn { display:inline-block; margin-top:1.25rem; background:var(--gold); color:var(--navy);
                padding:.75rem 1.5rem; border-radius:.5rem; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>
    <main class="card">
        <p class="code">@yield('code')</p>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <a class="btn" href="{{ url('/') }}">Return home</a>
    </main>
</body>
</html>
