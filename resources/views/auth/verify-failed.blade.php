<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Gagal</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f9fafb; min-height: 100vh; margin: 0; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 500px; text-align: center; }
        .icon { width: 80px; height: 80px; margin: 0 auto 20px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; }
        h1 { color: #111827; margin: 0 0 12px; font-size: 24px; }
        p { color: #6b7280; line-height: 1.6; }
        .btn { display: inline-block; background: #4f46e5; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; margin-top: 20px; font-weight: 500; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">❌</div>
        <h1>Verifikasi Gagal</h1>
        <p>{{ $message }}</p>
        <a href="{{ url('/booking/register') }}" class="btn">Daftar Ulang</a>
    </div>
</body>
</html>
