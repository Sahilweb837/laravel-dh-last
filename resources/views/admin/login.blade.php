<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Dhauladhar Heights Resort</title>
    <link rel="icon" type="image/png" href="{{ asset('images/dhr_logo_icon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top, #162340 0%, #060e1a 60%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            color: #e2e8f0; padding: 20px;
        }
        .box {
            width: 100%; max-width: 420px; background: #0f1a2e;
            border: 1px solid rgba(255,255,255,0.08); border-radius: 16px;
            padding: 36px 32px; box-shadow: 0 24px 60px rgba(0,0,0,0.45);
        }
        .logo { text-align: center; margin-bottom: 26px; }
        .logo img { width: 58px; margin-bottom: 10px; }
        .logo h1 { font-size: 21px; font-weight: 800; color: #fff; }
        .logo p { font-size: 12px; color: #cf9a2c; letter-spacing: 2px; text-transform: uppercase; margin-top: 4px; }
        label { display: block; font-size: 12px; font-weight: 600; color: #8b9bb4; margin-bottom: 6px; }
        input[type=text], input[type=password] {
            width: 100%; background: #0a1322; border: 1px solid rgba(255,255,255,0.1);
            color: #fff; padding: 12px 14px; border-radius: 9px; font-size: 14px; margin-bottom: 16px;
        }
        input:focus { outline: none; border-color: #cf9a2c; }
        button {
            width: 100%; background: #cf9a2c; color: #0b162c; font-weight: 800;
            border: none; padding: 13px; border-radius: 9px; font-size: 14px; cursor: pointer;
        }
        button:hover { filter: brightness(1.08); }
        .err { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.35); color: #fca5a5; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .ok { background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.35); color: #6ee7b7; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="box">
        <div class="logo">
            <img src="{{ asset('images/dhr_logo_icon.png') }}" alt="Resort Logo">
            <h1>Dhauladhar Heights</h1>
            <p>Admin Panel v2</p>
        </div>

        @if(session('success'))<div class="ok">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="err">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <label for="login">Username or Email</label>
            <input type="text" id="login" name="login" value="{{ old('login') }}" placeholder="admin or email" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>

            <label style="display:flex;align-items:center;gap:8px;margin-bottom:20px;cursor:pointer;font-weight:500;">
                <input type="checkbox" name="remember"> Keep me signed in
            </label>

            <button type="submit"><i class="fas fa-lock"></i> Sign In Securely</button>
        </form>
        <p style="text-align:center;margin-top:20px;font-size:12px;">
            <a href="{{ route('home') }}" style="color:#8b9bb4;text-decoration:none;">← Back to Website</a>
        </p>
    </div>
</body>
</html>
