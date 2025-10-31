<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book Management</title>

    <!-- Tailwind CDN fallback (for quick preview without npm build) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {} }
        }
    </script>

    <style>
        /* ---- Custom Utility Styles ---- */
        .btn { display:inline-block; padding:0.5rem 0.75rem; border-radius:0.375rem; font-weight:600; text-decoration:none; transition:all 0.2s ease; }
        .btn:hover { opacity:0.9; transform:scale(1.03); }
        .btn-primary { background:#2563eb; color:#fff; }
        .btn-success { background:#16a34a; color:#fff; }
        .btn-danger { background:#dc2626; color:#fff; }
        .btn-outline { background:transparent; border:1px solid #cbd5e1; color:#111827; }
        .btn-sm { padding:0.25rem 0.5rem; font-size:0.875rem; }

        /* ---- Navigation Bar Styles ---- */
        .nav { display:flex; gap:0.5rem; align-items:center; }
        .nav-link { display:inline-block; padding:0.5rem 0.75rem; color:#374151; text-decoration:none; border-bottom:2px solid transparent; border-radius:0.375rem; font-weight:500; }
        .nav-link:hover { color:#111827; background:transparent; border-bottom-color:#c7d2fe; }
        .nav-link.active { color:#2563eb; font-weight:700; border-bottom-color:#2563eb; background: rgba(37,99,235,0.06); }

        /* ---- Table Styling ---- */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        thead {
            background-color: #2563eb;
            color: white;
            text-transform: uppercase;
            font-size: 0.875rem;
        }

        th, td {
            padding: 0.75rem 1rem;
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        tbody tr:hover {
            background-color: #eff6ff;
            transition: background-color 0.2s;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        /* ---- Pagination ---- */
        .pagination { display:flex; justify-content:center; gap:0.25rem; margin-top:1rem; }
        .pagination a {
            padding:0.4rem 0.75rem;
            border-radius:0.375rem;
            border:1px solid #e5e7eb;
            text-decoration:none;
            background:white;
            color:#111827;
            font-size:0.9rem;
        }
        .pagination a:hover {
            background:#2563eb;
            color:white;
        }
        .pagination .active {
            background:#2563eb;
            color:#fff;
            border-color:#2563eb;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
    <!-- Header -->
    <header class="bg-white shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center gap-4 w-full justify-between">
                <div class="flex items-center gap-4">
                    <a href="{{ route('books.index') }}" class="text-2xl font-bold text-blue-700">Book Management</a>
                </div>

                <!-- Desktop nav -->
                <div class="hidden md:flex md:items-center">
                    <nav class="nav" aria-label="Main navigation">
                        <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.index') ? 'active' : '' }}">Books</a>
                        <a href="{{ route('borrow.form') }}" class="nav-link {{ request()->routeIs('borrow.*') ? 'active' : '' }}">Borrow / Return</a>
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">Users</a>
                        <a href="{{ route('books.create') }}" class="nav-link {{ request()->routeIs('books.create') ? 'active' : '' }}">Add Book</a>
                    </nav>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="nav-toggle" aria-expanded="false" aria-controls="nav-menu" class="p-2 rounded-md text-gray-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <svg id="nav-open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <svg id="nav-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Mobile nav menu -->
            <div id="nav-menu" class="md:hidden hidden mt-2">
                <nav class="flex flex-col bg-white p-2 rounded shadow-sm">
                    <a href="{{ route('books.index') }}" class="nav-link block py-2 px-3 {{ request()->routeIs('books.index') ? 'active' : '' }}">Books</a>
                    <a href="{{ route('borrow.form') }}" class="nav-link block py-2 px-3 {{ request()->routeIs('borrow.*') ? 'active' : '' }}">Borrow / Return</a>
                    <a href="{{ route('users.index') }}" class="nav-link block py-2 px-3 {{ request()->routeIs('users.*') ? 'active' : '' }}">Users</a>
                    <a href="{{ route('books.create') }}" class="nav-link block py-2 px-3 {{ request()->routeIs('books.create') ? 'active' : '' }}">Add Book</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main content -->
    <main class="max-w-7xl mx-auto p-4">
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-300 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800 border border-red-300 shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-4">
            @yield('content')
        </div>
    </main>
    <script>
        // Mobile nav toggle
        (function(){
            const btn = document.getElementById('nav-toggle');
            const menu = document.getElementById('nav-menu');
            const openIcon = document.getElementById('nav-open');
            const closeIcon = document.getElementById('nav-close');
            if (!btn) return;
            btn.addEventListener('click', function(){
                const isHidden = menu.classList.contains('hidden');
                if (isHidden) {
                    menu.classList.remove('hidden');
                    btn.setAttribute('aria-expanded','true');
                    if (openIcon) openIcon.classList.add('hidden');
                    if (closeIcon) closeIcon.classList.remove('hidden');
                } else {
                    menu.classList.add('hidden');
                    btn.setAttribute('aria-expanded','false');
                    if (openIcon) openIcon.classList.remove('hidden');
                    if (closeIcon) closeIcon.classList.add('hidden');
                }
            });
        })();
    </script>
</body>
</html>
