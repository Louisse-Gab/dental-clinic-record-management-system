{{--
    Shared layout for the error pages (403, 404, 419, 429, 500, 503).
    Styles are inline on purpose: the page still looks right even when
    the built CSS cannot be loaded (e.g. during a server error).
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') · @yield('title') | DENTALLY</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            padding: 24px; background: #f8fafc; color: #0f172a;
            font-family: "Nunito Sans", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        }
        .card {
            width: 100%; max-width: 480px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
            padding: 40px 28px; text-align: center; box-shadow: 0 1px 3px rgba(15, 23, 42, .06);
        }
        .brand { font-weight: 800; letter-spacing: .08em; color: #1d4ed8; font-size: 15px; }
        .code { margin: 18px 0 4px; font-size: 64px; line-height: 1; font-weight: 800; color: #1d4ed8; }
        h1 { margin: 8px 0 10px; font-size: 22px; }
        p { margin: 0 0 26px; color: #475569; line-height: 1.6; font-size: 15px; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }
        a.btn {
            display: inline-block; padding: 11px 18px; border-radius: 10px; font-weight: 700; font-size: 14px;
            text-decoration: none; border: 1px solid #1d4ed8; background: #1d4ed8; color: #fff;
        }
        a.btn.secondary { background: #fff; color: #1d4ed8; }
        a.btn:focus-visible { outline: 3px solid #bfdbfe; outline-offset: 2px; }
        @media (max-width: 420px) { .code { font-size: 52px; } .card { padding: 32px 20px; } a.btn { width: 100%; } }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">DENTALLY</div>
        <div class="code">@yield('code')</div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            {{-- 500/503 skip the login check: the database may be the thing that failed. --}}
            @hasSection('plain')
                <a class="btn" href="{{ url('/') }}">Go to Home</a>
            @else
                @auth
                    <a class="btn" href="{{ route('dashboard') }}">Go to Dashboard</a>
                @else
                    <a class="btn" href="{{ url('/') }}">Go to Login</a>
                @endauth
            @endif
            <a class="btn secondary" href="javascript:history.back()">Go Back</a>
        </div>
    </main>
</body>
</html>
