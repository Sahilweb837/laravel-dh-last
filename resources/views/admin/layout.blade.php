<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Dhauladhar Admin v2</title>
    <link rel="icon" type="image/png" href="{{ asset('images/dhr_logo_icon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #060e1a;
            --sidebar: #0a1322;
            --surface: #0f1a2e;
            --surface-2: #162340;
            --accent: #cf9a2c;
            --sky: #5dc5e3;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --text: #e2e8f0;
            --muted: #8b9bb4;
            --border: rgba(255,255,255,0.08);
            --radius: 12px;
        }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; }
        .sidebar { width: 256px; background: var(--sidebar); border-right: 1px solid var(--border); position: fixed; inset: 0 auto 0 0; display: flex; flex-direction: column; z-index: 40; }
        .brand { padding: 24px 20px; border-bottom: 1px solid var(--border); text-align: center; }
        .brand h2 { font-size: 18px; font-weight: 800; background: linear-gradient(135deg, var(--sky), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .brand small { display: block; font-size: 10px; letter-spacing: 2px; color: var(--muted); text-transform: uppercase; margin-top: 4px; }
        .nav { flex: 1; padding: 14px 10px; overflow-y: auto; }
        .nav a { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 8px; color: var(--muted); text-decoration: none; font-size: 13.5px; font-weight: 500; margin-bottom: 4px; transition: .2s; }
        .nav a i { width: 18px; text-align: center; }
        .nav a:hover { background: rgba(93,197,227,0.08); color: #fff; }
        .nav a.active { background: linear-gradient(90deg, rgba(207,154,44,0.2), rgba(207,154,44,0.04)); color: var(--accent); border-left: 3px solid var(--accent); }
        .nav-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: #52607a; padding: 14px 14px 6px; font-weight: 700; }
        .sidebar-foot { padding: 16px 20px; border-top: 1px solid var(--border); }
        .main { margin-left: 256px; flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .topbar { height: 68px; background: var(--sidebar); border-bottom: 1px solid var(--border); padding: 0 28px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 30; }
        .topbar h1 { font-size: 19px; font-weight: 700; color: #fff; }
        .content { padding: 26px 28px; flex: 1; }
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 22px; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; border: none; transition: .2s; }
        .btn-gold { background: var(--accent); color: #0b162c; }
        .btn-gold:hover { filter: brightness(1.08); }
        .btn-sky { background: rgba(93,197,227,0.15); color: var(--sky); border: 1px solid rgba(93,197,227,0.3); }
        .btn-ghost { background: var(--surface-2); color: var(--text); border: 1px solid var(--border); }
        .btn-danger { background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.3); }
        .btn-sm { padding: 6px 11px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th { text-align: left; padding: 12px 14px; color: var(--muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; border-bottom: 1px solid var(--border); }
        td { padding: 13px 14px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .badge-green { background: rgba(16,185,129,0.15); color: #34d399; }
        .badge-yellow { background: rgba(245,158,11,0.15); color: #fbbf24; }
        .badge-blue { background: rgba(93,197,227,0.15); color: var(--sky); }
        .badge-red { background: rgba(239,68,68,0.15); color: #f87171; }
        .alert { padding: 13px 16px; border-radius: 9px; margin-bottom: 20px; font-size: 13.5px; }
        .alert-success { background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.35); color: #6ee7b7; }
        .alert-error { background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.35); color: #fca5a5; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
        .form-group { margin-bottom: 16px; }
        .form-group.full { grid-column: 1 / -1; }
        label { display: block; font-size: 12.5px; font-weight: 600; color: var(--muted); margin-bottom: 6px; }
        input[type=text], input[type=email], input[type=password], input[type=number], input[type=date], input[type=url], select, textarea {
            width: 100%; background: var(--sidebar); border: 1px solid var(--border); color: #fff;
            padding: 10px 13px; border-radius: 8px; font-size: 14px; font-family: inherit;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--accent); }
        @media (max-width: 900px) {
            .sidebar { width: 220px; transform: translateX(-100%); }
            .main { margin-left: 0; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <h2>Dhauladhar Admin</h2>
            <small>Control Panel v2</small>
        </div>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge-high"></i> Dashboard</a>

            <div class="nav-label">Content</div>
            <a href="{{ route('admin.blogs.index') }}" class="{{ request()->routeIs('admin.blogs.index','admin.blogs.create','admin.blogs.edit') ? 'active' : '' }}"><i class="fas fa-newspaper"></i> Blogs</a>
            <a href="{{ route('admin.blogs.builder') }}" class="{{ request()->routeIs('admin.blogs.builder*') ? 'active' : '' }}"><i class="fas fa-cubes"></i> Blog Builder</a>
            <a href="{{ route('admin.rooms.index') }}" class="{{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}"><i class="fas fa-bed"></i> Rooms &amp; Suites</a>
            <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"><i class="fas fa-star"></i> Reviews</a>

            <div class="nav-label">Leads &amp; SEO</div>
            <a href="{{ route('admin.inquiries.index') }}" class="{{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}"><i class="fas fa-envelope-open-text"></i> Inquiries</a>
            <a href="{{ route('admin.subscribers.index') }}" class="{{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Subscribers</a>
            <a href="{{ route('admin.seo.index') }}" class="{{ request()->routeIs('admin.seo.*') ? 'active' : '' }}"><i class="fas fa-magnifying-glass-chart"></i> SEO Settings</a>

            <div class="nav-label">Website</div>
            <a href="{{ route('home') }}" target="_blank"><i class="fas fa-arrow-up-right-from-square"></i> View Live Site</a>
        </nav>
        <div class="sidebar-foot">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger" style="width:100%; justify-content:center;">
                    <i class="fas fa-right-from-bracket"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <h1>@yield('header', 'Dashboard')</h1>
            <div style="display:flex; align-items:center; gap:12px;">
                <span style="font-size:13px; color:var(--muted);">{{ auth()->user()->name ?? 'Admin' }}</span>
                <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--sky),var(--accent));color:#0b162c;font-weight:800;display:flex;align-items:center;justify-content:center;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> {{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
                </div>
            @endif

            @yield('content')
        </div>
    </div>
    @stack('scripts')
</body>
</html>
