<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Training Institute')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --blue: #4a6aa8;
            --blue-dark: #3d5a94;
            --blue-soft: #e8eef8;
            --red: #cf5c5c;
            --radius: 8px;
        }
        * { box-sizing: border-box; }

        body {
            margin: 0;
            overflow-x: hidden;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6fa;
            color: #1f2937;
        }

        /* Navbar */
        nav {
            background: var(--blue);
            width: calc(100% - 32px);
            max-width: 900px;
            margin: 16px auto;
            padding: 10px 16px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 12px rgba(74, 106, 168, .25);
        }
        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: var(--radius);
            transition: background .2s;
        }
        nav a:hover { background: rgba(255, 255, 255, .18); }
        nav form { margin: 0 0 0 auto; }
        nav button { background: #fff; color: var(--blue); }
        nav button:hover { background: var(--blue-soft); }

        /* Layout */
        .container { max-width: 900px; margin: 24px auto; padding: 0 16px; }
        .container h1 { margin-top: 0; }
        .container a { color: var(--blue); text-decoration: none; font-weight: 500; }

        /* All buttons and button-like links */
        button, a[href$="/create"], td a {
            display: inline-block;
            padding: 8px 16px;
            border: none;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background .2s;
        }
        .container button, a[href$="/create"] { background: var(--blue); color: #fff !important; }
        .container button:hover, a[href$="/create"]:hover { background: var(--blue-dark); }
        a[href$="/create"] { margin-bottom: 4px; }
        button:disabled { opacity: .5; cursor: not-allowed; }

        /* Table */
        table {
            width: 100%;
            border: 0;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
            margin-top: 16px;
        }
        th, td { border: 0; padding: 12px 14px; font-size: 14px; vertical-align: middle; }
        th {
            background: var(--blue-soft);
            color: #374151;
            text-align: left;
            border-bottom: 2px solid #d5dff0;
        }
        td { border-bottom: 1px solid #e5e7eb; }
        tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f7f9fd; }

        /* Row actions: View / Edit / Delete */
        td a, td button { padding: 6px 14px; font-size: 13px; margin: 0 6px 0 0; }
        td a { background: var(--blue-soft); }
        td a[href$="/edit"] { background: #fdf3d7; color: #a16207; }
        td form { display: inline-block; margin: 0; }
        .container td button { background: var(--red); margin: 0; }
        .container td button:hover { background: #b84d4d; }

        /* Form fields */
        input, select, textarea {
            width: 100%;
            max-width: 420px;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #d1d5db;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 15px;
            background: #fff;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(74, 106, 168, .18);
        }
        label { font-weight: 600; font-size: 14px; }

        /* Search box and pagination */
        .form-group { margin-top: 16px; }
        .pagination { display: flex; align-items: center; gap: 12px; margin-top: 16px; }

        /* Login / Register box */
        .card {
            max-width: 420px;
            margin: 30px auto;
            padding: 28px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
        }
        .card h1 { margin-top: 0; }
        .card .field { margin-bottom: 16px; }
        .card label { display: block; }
        .card input { max-width: 100%; }
        .card button { width: 100%; margin-top: 8px; padding: 11px; font-size: 15px; }

        .success { color: #166534; background: #e3f4e8; padding: 10px 14px; border-radius: var(--radius); }
        .error { color: #b91c1c; }
    </style>
</head>
<body>
    <x-navbar />

    <div class="container">
        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>