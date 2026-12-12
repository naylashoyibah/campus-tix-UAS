<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CAMPUS TIX') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(circle at 15% 20%, rgba(190, 120, 255, .25), transparent 30%),
                radial-gradient(circle at 85% 80%, rgba(255, 105, 180, .18), transparent 30%),
                linear-gradient(135deg, #f8f6ff, #fdf7fc);
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 16px;
        }

        .auth-container {
            width: 100%;
            max-width: 460px;
        }

        .brand {
            text-align: center;
            margin-bottom: 25px;
        }

        .brand-icon {
            width: 55px;
            height: 55px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 17px;
            color: white;
            font-size: 25px;
            background: linear-gradient(135deg, #6425c7, #a23bd1);
            box-shadow: 0 8px 20px rgba(100, 37, 199, .22);
            margin-bottom: 12px;
        }

        .brand-name {
            color: #32145d;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: .5px;
            margin: 0;
        }

        .brand-caption {
            color: #858096;
            font-size: 13px;
            margin-top: 5px;
        }

        .auth-card {
            background: #fff;
            border: 1px solid #eee8f7;
            border-radius: 20px;
            padding: 34px;
            box-shadow: 0 15px 45px rgba(45, 20, 80, .09);
        }

        .auth-title {
            color: #29134d;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .auth-description {
            color: #858096;
            font-size: 14px;
            margin-bottom: 26px;
        }

        .form-label {
            color: #403653;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control {
            min-height: 47px;
            border: 1px solid #e5dfed;
            border-radius: 10px;
            font-size: 14px;
            padding: 11px 14px;
        }

        .form-control:focus {
            border-color: #853bd1;
            box-shadow: 0 0 0 3px rgba(133, 59, 209, .12);
        }

        .btn-auth {
            width: 100%;
            min-height: 47px;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 14px;
            font-weight: 700;
            background: linear-gradient(100deg, #762bd0, #a33bd0);
            transition: .2s ease;
        }

        .btn-auth:hover {
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(118, 43, 208, .22);
        }

        .auth-link {
            color: #7830c5;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-link:hover {
            color: #a33bd0;
            text-decoration: underline;
        }

        .auth-footer {
            color: #9992a5;
            font-size: 12px;
            text-align: center;
            margin-top: 22px;
        }

        .form-check-label {
            color: #777084;
            font-size: 13px;
        }

        .form-check-input:checked {
            background-color: #853bd1;
            border-color: #853bd1;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 25px 20px;
            }

            .auth-title {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>
    <main class="auth-wrapper">
        <div class="auth-container">
            {{ $slot }}

            <div class="auth-footer">
                © {{ date('Y') }} CAMPUS TIX. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </main>
</body>
</html>