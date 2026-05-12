<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Berhasil Diverifikasi</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f9fafb; min-height: 100vh; margin: 0; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 500px; text-align: center; }
        .icon { width: 80px; height: 80px; margin: 0 auto 20px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; }
        h1 { color: #111827; margin: 0 0 12px; font-size: 24px; }
        p { color: #6b7280; line-height: 1.6; }
        .btn { display: inline-block; background: #4f46e5; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; margin-top: 20px; font-weight: 500; }
        .btn:hover { background: #4338ca; }
        .info { background: #fef3c7; border: 1px solid #fde68a; padding: 12px; border-radius: 8px; margin-top: 20px; color: #92400e; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">✅</div>
        <h1>
            @if($alreadyVerified)
                Email Sudah Diverifikasi
            @else
                Email Berhasil Diverifikasi!
            @endif
        </h1>
        <p>
            Halo <strong>{{ $user->name }}</strong>!<br>
            @if($alreadyVerified)
                Email Anda sebelumnya sudah diverifikasi.
            @else
                Terima kasih telah memverifikasi email Anda.
            @endif
        </p>

        @if(!$user->approved_at)
            <div class="info">
                ⏳ Akun Anda sekarang sedang <strong>menunggu approval admin</strong>. 
                Anda akan menerima email lagi saat akun sudah disetujui dan bisa digunakan.
            </div>
        @else
            <a href="{{ url('/booking/login') }}" class="btn">Login Sekarang</a>
        @endif
    </div>
</body>
</html>
