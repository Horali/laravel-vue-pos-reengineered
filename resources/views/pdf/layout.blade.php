<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 11px; color: #1e293b; margin: 0; }
        .header { border-bottom: 2px solid #2557eb; padding-bottom: 8px; margin-bottom: 14px; }
        .header h1 { font-size: 18px; margin: 0; color: #0f172a; }
        .header p { margin: 4px 0 0; color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #eef4ff; color: #1d45cf; text-align: left; font-size: 10px; text-transform: uppercase; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; vertical-align: top; }
        tr:nth-child(even) td { background: #f8fafc; }
        .right { text-align: right; }
        .center { text-align: center; }
        .muted { color: #64748b; }
        .badge { padding: 2px 6px; border-radius: 8px; font-size: 9px; }
        .badge-admin { background: #dbe7fe; color: #1d45cf; }
        .badge-kasir { background: #e2e8f0; color: #334155; }
        ul { margin: 0; padding-left: 14px; }
        tfoot td { font-weight: bold; background: #f1f5f9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>@yield('title')</h1>
        <p>{{ config('app.name') }} &middot; Dicetak {{ now()->locale('id')->translatedFormat('d F Y H:i') }}</p>
    </div>

    @yield('content')
</body>
</html>
