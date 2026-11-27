<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} | ABog Furniture</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;background:#0c0a09;color:#f5f5f4;font-family:Figtree,system-ui,-apple-system,Segoe UI,sans-serif;text-align:center}
        .wrap{max-width:30rem}.code{font-size:clamp(5rem,22vw,9rem);font-weight:900;line-height:1;color:#8c7b6d;letter-spacing:-.04em}
        h1{margin:.5rem 0 .75rem;font-size:1.6rem}p{margin:0 0 1.75rem;color:#a8a29e;line-height:1.6}
        a.btn{display:inline-block;padding:.85rem 1.75rem;border-radius:999px;background:#8c7b6d;color:#fff;font-weight:600;text-decoration:none}a.btn:hover{background:#9c8c7d}
        .alt{display:block;margin-top:1rem;color:#a8a29e;font-size:.9rem}
    </style>
</head>
<body>
    <main class="wrap">
        <div class="code" aria-hidden="true">{{ $code }}</div>
        <h1>{{ $title }}</h1>
        <p>{{ $message }}</p>
        <a class="btn" href="/">Back to homepage</a>
        <a class="alt" href="/collections">Browse the collections</a>
    </main>
</body>
</html>
