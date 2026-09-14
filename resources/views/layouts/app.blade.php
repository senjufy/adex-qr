<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adex - Qr Manager</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('adex_head.jpg') }}">
    <style>
        :root {
            --brand-blue: #2688c0;
            --brand-blue-dark: #166088;
            --brand-blue-text: #0c5d8c;
            --brand-blue-light: #eff8fc;
            --brand-blue-border: #bae6fd;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --border-color: #e2e8f0;
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            color-scheme: light;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            background: var(--bg-page);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.25rem 1rem;
            width: 100%;
        }

        .nav {
            background: #0f172a;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .nav .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .brand {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .brand img {
            display: block;
            height: 38px;
            width: auto;
            object-fit: contain;
        }

        .card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.05), 0 1px 2px -1px rgba(15, 23, 42, 0.05);
            border: 1px solid var(--border-color);
        }

        .mb-1 { margin-bottom: 0.75rem; }
        .mb-2 { margin-bottom: 1.25rem; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border-color);
            text-align: left;
        }

        td {
            border-bottom: 1px solid #f1f5f9;
            text-align: left;
            padding: 0.85rem 1rem;
            vertical-align: middle;
            font-size: 0.92rem;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.4rem;
            font-size: 0.88rem;
            color: #334155;
        }

        input[type="text"], select, textarea, input[type="file"] {
            width: 100%;
            box-sizing: border-box;
            padding: 0.65rem 0.85rem;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.92rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input[type="text"]:focus, select:focus, textarea:focus {
            border-color: var(--brand-blue);
            box-shadow: 0 0 0 3px rgba(38, 136, 192, 0.15);
        }

        button, .btn {
            background: var(--brand-blue);
            color: #fff;
            border: 0;
            border-radius: 8px;
            padding: 0.55rem 0.95rem;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            transition: background 0.15s ease, transform 0.08s ease, box-shadow 0.15s ease;
        }

        button:hover, .btn:hover {
            background: var(--brand-blue-dark);
            box-shadow: 0 2px 6px rgba(38, 136, 192, 0.25);
        }

        button:active, .btn:active {
            transform: scale(0.99);
        }

        .btn-secondary {
            background: #475569;
        }

        .btn-secondary:hover {
            background: #334155;
            box-shadow: 0 2px 6px rgba(51, 65, 85, 0.25);
        }

        .btn-danger {
            background: #ef4444;
        }

        .btn-danger:hover {
            background: #dc2626;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.25);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
            color: #64748b;
            font-weight: 600;
            font-size: 0.88rem;
            margin-bottom: 1rem;
            transition: color 0.15s;
        }

        .btn-back:hover {
            color: var(--text-dark);
        }

        .btn-danger:disabled {
            background: #fca5a5;
            cursor: not-allowed;
            box-shadow: none;
        }

        .muted { color: #64748b; font-size: 0.88rem; }
        .error { color: #dc2626; font-size: 0.85rem; margin-top: 0.35rem; font-weight: 500; }
        
        .status {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 0.85rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.25rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.92rem;
        }

        .actions { display: flex; gap: 0.4rem; flex-wrap: wrap; }
        .actions-grid { display: grid; grid-template-columns: repeat(2, minmax(110px, 1fr)); gap: 0.4rem; }
        .actions-grid > .btn,
        .actions-grid > .inline-form > .btn { width: 100%; text-align: center; box-sizing: border-box; }
        .inline-form { margin: 0; }
        .hidden { display: none; }

        /* Autocomplete Styles */
        .autocomplete-container { position: relative; }
        .autocomplete-results { 
            position: absolute; 
            top: 100%; 
            left: 0; 
            right: 0; 
            background: #fff; 
            border: 1px solid #cbd5e1; 
            border-radius: 0 0 8px 8px; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,.1); 
            z-index: 1000; 
            max-height: 250px; 
            overflow-y: auto; 
            display: none; 
        }
        .autocomplete-item { 
            padding: 0.75rem 1rem; 
            cursor: pointer; 
            border-bottom: 1px solid #f1f5f9; 
            transition: background 0.15s;
            text-align: left;
            font-size: 0.9rem;
        }
        .autocomplete-item:hover { background: var(--brand-blue-light); }
        .autocomplete-item:last-child { border-bottom: 0; }
        .autocomplete-item .sop-tag { color: var(--brand-blue); font-weight: bold; font-size: 0.82rem; margin-right: 0.5rem; background: var(--brand-blue-light); padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>
    <nav class="nav">
        <div class="container">
            <div class="nav-left">
                <a class="brand" href="{{ route('home') }}" title="Adex QR Operations Portal">
                    <img src="{{ asset('navLogo.jpeg') }}" alt="Adex QR Manager">
                </a>
            </div>
            <div>
                @if(session()->has('admin_authenticated'))
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.82rem; background: #334155;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            Logout
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </nav>
    <main class="container" style="flex: 1;">
        @if (session('status'))
            <div class="status">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
