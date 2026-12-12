<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak - CAMPUS TIX</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            background: #FCF6F5;
            color: #322127;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .error-card {
            max-width: 460px;
            width: 100%;
            background: #FFFFFF;
            border: 1px solid #F1D8D2;
            border-radius: 18px;
            padding: 36px 28px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(185, 95, 115, 0.08);
        }
        .error-badge {
            width: 64px;
            height: 64px;
            margin: 0 auto 18px;
            border-radius: 16px;
            background: #FFD6DF;
            color: #7A1F36;
            border: 1px solid #F7BECA;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }
        .error-code {
            font-size: 42px;
            font-weight: 800;
            color: #D95D78;
            line-height: 1.1;
            margin-bottom: 8px;
        }
        .error-title {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .error-desc {
            font-size: 13.5px;
            color: #8C6E76;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            background: #D95D78;
            color: #FFFFFF;
            font-weight: 600;
            font-size: 13.5px;
            padding: 11px 20px;
            border-radius: 10px;
        }
        .btn-back:hover {
            background: #C44A65;
            color: #FFFFFF;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-badge">
            <i class="bi bi-shield-lock"></i>
        </div>
        <div class="error-code">403</div>
        <div class="error-title">Akses Ditolak</div>
        <p class="error-desc">
            {{ $exception->getMessage() ?: 'Akun Anda tidak memiliki izin untuk mengakses halaman administrasi CAMPUS TIX.' }}
        </p>
        <a href="{{ route('user.beranda') }}" class="btn-back">
            <i class="bi bi-house-door"></i> Kembali ke Beranda
        </a>
    </div>
</body>
</html>