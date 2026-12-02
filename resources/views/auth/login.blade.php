<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login Administrator — DÉ JOUWÉ</title>

    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Dé Jouwé Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/dejouwe.css') }}">

    <style>
        body {
            background-color: #f6f5ef;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1f2419;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .dj-login-card {
            background-color: #ebe8df;
            border: 1px solid #dcd8cc;
            width: 100%;
            max-width: 470px;
            padding: 2.75rem 2.5rem;
        }
        .dj-login-kicker {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            color: #6b6a61;
            text-transform: uppercase;
        }
        .dj-login-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 600;
            color: #1f2419;
            margin-top: 0.5rem;
            margin-bottom: 0.65rem;
        }
        .dj-login-subtitle {
            font-size: 0.88rem;
            color: #5e5d55;
            line-height: 1.55;
            margin-bottom: 1.75rem;
        }
        .dj-login-label {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            color: #4c4b44;
            text-transform: uppercase;
            margin-bottom: 0.45rem;
        }
        .dj-login-input {
            background-color: #f9f8f4;
            border: 1px solid #d5d0c3;
            border-radius: 0;
            padding: 0.7rem 0.9rem;
            font-size: 0.92rem;
            color: #1f2419;
        }
        .dj-login-input:focus {
            background-color: #ffffff;
            border-color: #5f6b47;
            box-shadow: none;
        }
        .dj-login-btn {
            background-color: #5f6b47;
            border: 1px solid #5f6b47;
            color: #ffffff;
            border-radius: 0;
            padding: 0.85rem 1rem;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            transition: background-color 0.2s ease;
        }
        .dj-login-btn:hover {
            background-color: #4d5739;
            border-color: #4d5739;
            color: #ffffff;
        }
        .dj-login-divider {
            border-top: 1px solid #d6d2c6;
            margin: 1.5rem 0 1rem;
        }
        .dj-login-hint {
            font-size: 0.8rem;
            color: #6b6a61;
        }
        .dj-back-link {
            font-size: 0.8rem;
            letter-spacing: 0.08em;
            color: #5e5d55;
            text-decoration: none;
            margin-top: 1.25rem;
            display: inline-block;
        }
        .dj-back-link:hover {
            color: #1f2419;
        }
    </style>
</head>
<body>

    <div class="dj-login-card">
        <div class="text-center">
            <div class="dj-login-kicker">RESTRICTED ACCESS</div>
            <h1 class="dj-login-title">Login Administrator</h1>
            <p class="dj-login-subtitle">
                Masuk untuk mengelola katalog produk, kategori, pelanggan, dan pesanan Dé Jouwé.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-0 small py-2 mb-3">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label dj-login-label">EMAIL ADMIN</label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       placeholder="admin@dejouwe.id"
                       class="form-control dj-login-input"
                       required
                       autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label dj-login-label">PASSWORD</label>
                <input type="password"
                       name="password"
                       id="password"
                       placeholder="Masukkan password"
                       class="form-control dj-login-input"
                       required>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input rounded-0" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small text-muted" for="remember">
                    Ingat sesi login saya
                </label>
            </div>

            <button type="submit" class="btn dj-login-btn w-100">
                MASUK KE DASHBOARD
            </button>
        </form>

        <div class="dj-login-divider"></div>

        <div class="text-center dj-login-hint">
            Akun Default: <strong>admin@dejouwe.id</strong> / <strong>password123</strong>
        </div>
    </div>

    <a href="{{ route('home') }}" class="dj-back-link">&larr; Kembali ke Toko DÉ JOUWÉ</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>