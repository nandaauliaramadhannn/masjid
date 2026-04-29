<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php $mosqueSetting = \App\Models\MosqueSetting::getSettings(); @endphp
    <title>@yield('title', 'Admin Panel') - {{ $mosqueSetting->name ?? config('app.name') }}</title>
    @if($mosqueSetting->logo)
    <link rel="icon" href="{{ asset('storage/'.$mosqueSetting->logo) }}" type="image/png">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{
            --teal-50:#f0fdfa;--teal-100:#ccfbf1;--teal-200:#99f6e4;--teal-300:#5eead4;
            --teal-400:#2dd4bf;--teal-500:#14b8a6;--teal-600:#0d9488;--teal-700:#0f766e;
            --teal-800:#115e59;--teal-900:#134e4a;
            --gray-50:#f8fafc;--gray-100:#f1f5f9;--gray-200:#e2e8f0;--gray-300:#cbd5e1;
            --gray-400:#94a3b8;--gray-500:#64748b;--gray-600:#475569;--gray-700:#334155;
            --gray-800:#1e293b;--gray-900:#0f172a;
        }
        *{font-family:'Inter',sans-serif;margin:0;padding:0;box-sizing:border-box}
        body{background:#f8fafc;color:#1e293b}

        /* === SIDEBAR === */
        .sidebar{
            background:#fff;border-right:1px solid #e2e8f0;
            width:260px;position:fixed;top:0;left:0;bottom:0;z-index:50;
            display:flex;flex-direction:column;
        }
        .sidebar-brand{padding:1.25rem 1.5rem;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;gap:0.75rem}
        .sidebar-brand .icon{width:2.25rem;height:2.25rem;background:linear-gradient(135deg,var(--teal-600),var(--teal-500));border-radius:0.5rem;display:flex;align-items:center;justify-content:center}
        .sidebar-brand .name{font-size:0.9rem;font-weight:700;color:var(--gray-800)}
        .sidebar-brand .sub{font-size:0.7rem;color:var(--gray-400)}

        .sidebar nav{flex:1;padding:1rem 0.75rem;overflow-y:auto;display:flex;flex-direction:column;gap:0.15rem}
        .sidebar .nav-label{font-size:0.65rem;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.1em;padding:0.75rem 1rem 0.35rem}
        .sidebar-link{display:flex;align-items:center;gap:0.75rem;padding:0.6rem 1rem;border-radius:0.5rem;color:var(--gray-600);font-size:0.85rem;font-weight:500;transition:all .2s;text-decoration:none;border:1px solid transparent}
        .sidebar-link:hover{background:var(--teal-50);color:var(--teal-700)}
        .sidebar-link.active{background:linear-gradient(135deg,var(--teal-50),rgba(20,184,166,0.08));color:var(--teal-700);border:1px solid rgba(20,184,166,0.2);font-weight:600}
        .sidebar-link svg{width:1.125rem;height:1.125rem;flex-shrink:0}
        .sidebar-bottom{padding:0.75rem;border-top:1px solid #e2e8f0}
        .sidebar-bottom .sidebar-link.tv-link{color:var(--teal-600)}
        .sidebar-bottom .sidebar-link.logout-link{color:#ef4444}

        /* === HEADER === */
        .top-header{
            background:rgba(255,255,255,0.85);backdrop-filter:blur(20px);
            border-bottom:1px solid #e2e8f0;padding:0.875rem 2rem;
            display:flex;align-items:center;justify-content:space-between;
            position:sticky;top:0;z-index:40;
        }
        .top-header h1{font-size:1.1rem;font-weight:700;color:var(--gray-800)}
        .top-header p{font-size:0.75rem;color:var(--gray-400);margin-top:0.1rem}
        .top-header .user{display:flex;align-items:center;gap:0.75rem}
        .top-header .user-name{font-size:0.8rem;color:var(--gray-500)}
        .top-header .avatar{width:2rem;height:2rem;background:linear-gradient(135deg,var(--teal-500),var(--teal-600));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;color:#fff}

        /* === CARDS === */
        .card{background:#fff;border:1px solid #e2e8f0;border-radius:0.75rem;padding:1.5rem;box-shadow:0 1px 3px rgba(0,0,0,0.04)}
        .card-hover:hover{border-color:var(--teal-200);transform:translateY(-1px);transition:all .3s;box-shadow:0 4px 12px rgba(0,0,0,0.06)}

        /* === BUTTONS === */
        .btn-primary{background:linear-gradient(135deg,var(--teal-600),var(--teal-500));color:#fff;padding:0.5rem 1.25rem;border-radius:0.5rem;font-size:0.85rem;font-weight:600;border:none;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:0.5rem;text-decoration:none}
        .btn-primary:hover{background:linear-gradient(135deg,var(--teal-500),var(--teal-400));transform:translateY(-1px);box-shadow:0 4px 15px rgba(13,148,136,0.25)}
        .btn-danger{background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;padding:0.5rem 1rem;border-radius:0.5rem;font-size:0.8rem;font-weight:600;border:none;cursor:pointer;transition:all .2s;text-decoration:none}
        .btn-danger:hover{background:linear-gradient(135deg,#f87171,#ef4444)}
        .btn-warning{background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;padding:0.5rem 1rem;border-radius:0.5rem;font-size:0.8rem;font-weight:600;border:none;cursor:pointer;transition:all .2s;text-decoration:none}
        .btn-warning:hover{background:linear-gradient(135deg,#fbbf24,#f59e0b)}
        .btn-ghost{background:transparent;border:1px solid var(--gray-200);color:var(--gray-600);padding:0.5rem 1rem;border-radius:0.5rem;font-size:0.8rem;font-weight:500;cursor:pointer;transition:all .2s;text-decoration:none}
        .btn-ghost:hover{border-color:var(--teal-300);color:var(--teal-700);background:var(--teal-50)}

        /* === TABLE === */
        .table-container{overflow-x:auto}
        .data-table{width:100%;border-collapse:collapse}
        .data-table th{padding:0.75rem 1rem;text-align:left;font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--gray-400);border-bottom:1px solid #e2e8f0;background:var(--gray-50)}
        .data-table td{padding:0.75rem 1rem;font-size:0.85rem;border-bottom:1px solid #f1f5f9;color:var(--gray-700)}
        .data-table tr:hover td{background:var(--teal-50)}

        /* === FORM === */
        .form-group{margin-bottom:1.25rem}
        .form-label{display:block;font-size:0.8rem;font-weight:600;color:var(--gray-600);margin-bottom:0.4rem;text-transform:uppercase;letter-spacing:0.025em}
        .form-input{width:100%;padding:0.6rem 0.875rem;background:#fff;border:1px solid var(--gray-200);border-radius:0.5rem;color:var(--gray-800);font-size:0.85rem;transition:all .2s;outline:none}
        .form-input:focus{border-color:var(--teal-400);box-shadow:0 0 0 3px rgba(20,184,166,0.1)}
        .form-input::placeholder{color:var(--gray-400)}
        select.form-input{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 0.75rem center}
        textarea.form-input{min-height:80px;resize:vertical}

        /* === BADGES === */
        .badge{display:inline-flex;align-items:center;padding:0.2rem 0.6rem;border-radius:9999px;font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.025em}
        .badge-success{background:rgba(16,185,129,0.1);color:#059669;border:1px solid rgba(16,185,129,0.2)}
        .badge-danger{background:rgba(239,68,68,0.1);color:#dc2626;border:1px solid rgba(239,68,68,0.2)}
        .badge-info{background:rgba(20,184,166,0.1);color:var(--teal-700);border:1px solid rgba(20,184,166,0.2)}

        /* === ALERTS === */
        .alert{padding:0.875rem 1.25rem;border-radius:0.5rem;font-size:0.85rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:0.5rem}
        .alert-success{background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);color:#059669}
        .alert-error{background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);color:#dc2626}

        /* === STAT CARDS === */
        .stat-card{position:relative;overflow:hidden}
        .stat-card::before{content:'';position:absolute;top:-10px;right:-10px;width:80px;height:80px;border-radius:50%;filter:blur(40px);opacity:0.12}
        .stat-card.cyan::before{background:#06b6d4}
        .stat-card.blue::before{background:#3b82f6}
        .stat-card.emerald::before{background:#10b981}
        .stat-card.amber::before{background:#f59e0b}
        .stat-card.rose::before{background:#f43f5e}
        .stat-card.violet::before{background:#8b5cf6}

        /* === TOGGLE === */
        .toggle-switch{position:relative;width:2.75rem;height:1.5rem}
        .toggle-switch input{opacity:0;width:0;height:0}
        .toggle-slider{position:absolute;cursor:pointer;inset:0;background:var(--gray-200);border:1px solid var(--gray-300);border-radius:9999px;transition:.3s}
        .toggle-slider::before{content:'';position:absolute;height:1rem;width:1rem;left:0.2rem;bottom:0.18rem;background:#fff;border-radius:50%;transition:.3s;box-shadow:0 1px 3px rgba(0,0,0,0.15)}
        .toggle-switch input:checked+.toggle-slider{background:var(--teal-500);border-color:var(--teal-500)}
        .toggle-switch input:checked+.toggle-slider::before{transform:translateX(1.25rem);background:#fff}

        /* === ANIMATIONS === */
        @keyframes fadeIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
        .fade-in{animation:fadeIn .4s ease-out}

        /* === PAGINATION === */
        .pagination-wrapper{display:flex;justify-content:center;gap:0.25rem;margin-top:1.5rem}
        .pagination-wrapper nav span,.pagination-wrapper nav a{display:inline-flex;align-items:center;justify-content:center;min-width:2rem;height:2rem;padding:0 0.5rem;border-radius:0.375rem;font-size:0.8rem;font-weight:500;border:1px solid var(--gray-200);color:var(--gray-500);transition:all .2s;text-decoration:none}
        .pagination-wrapper nav a:hover{background:var(--teal-50);color:var(--teal-700);border-color:var(--teal-200)}
        .pagination-wrapper nav span[aria-current="page"] span{background:linear-gradient(135deg,var(--teal-600),var(--teal-500));color:#fff;border-color:var(--teal-500)}
    </style>
</head>
<body>
    <div style="display:flex;min-height:100vh">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                @if($mosqueSetting->logo)
                <img src="{{ asset('storage/'.$mosqueSetting->logo) }}" alt="Logo" style="width:36px;height:36px;border-radius:0.5rem;object-fit:cover">
                @else
                <div class="icon">
                    <svg width="18" height="18" fill="white" viewBox="0 0 24 24"><path d="M12 2L2 7v10l10 5 10-5V7L12 2zm0 2.18L19.35 7.5 12 10.82 4.65 7.5 12 4.18z"/></svg>
                </div>
                @endif
                <div>
                    <div class="name">{{ $mosqueSetting->name ?? 'Masjid TV' }}</div>
                    <div class="sub">Admin Panel</div>
                </div>
            </div>

            <nav>
                <div class="nav-label">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    Dashboard
                </a>

                <div class="nav-label">Konten</div>
                <a href="{{ route('admin.prayer-times.index') }}" class="sidebar-link {{ request()->routeIs('admin.prayer-times.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Waktu Sholat
                </a>
                <a href="{{ route('admin.finances.index') }}" class="sidebar-link {{ request()->routeIs('admin.finances.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Keuangan
                </a>
                <a href="{{ route('admin.donations.index') }}" class="sidebar-link {{ request()->routeIs('admin.donations.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    Donasi
                </a>
                <a href="{{ route('admin.friday-sermons.index') }}" class="sidebar-link {{ request()->routeIs('admin.friday-sermons.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    Khutbah Jum'at
                </a>
                <a href="{{ route('admin.imams.index') }}" class="sidebar-link {{ request()->routeIs('admin.imams.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Dewan Imam
                </a>
                <a href="{{ route('admin.dkm-members.index') }}" class="sidebar-link {{ request()->routeIs('admin.dkm-members.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    Struktur DKM
                </a>
                <a href="{{ route('admin.announcements.index') }}" class="sidebar-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    Pengumuman
                </a>
                <a href="{{ route('admin.running-texts.index') }}" class="sidebar-link {{ request()->routeIs('admin.running-texts.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                    Running Text
                </a>

                <div class="nav-label">Pengaturan</div>
                <a href="{{ route('admin.slides.index') }}" class="sidebar-link {{ request()->routeIs('admin.slides.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V20M17 4V20M3 8H7M17 8H21M3 12H21M3 16H7M17 16H21M7 20H17M7 4H17"/></svg>
                    Pengaturan Slide
                </a>
                <a href="{{ route('admin.settings.mosque') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Pengaturan Masjid
                </a>
            </nav>

            <!-- Bottom section -->
            <div class="sidebar-bottom">
                <a href="{{ route('tv.display') }}" target="_blank" class="sidebar-link tv-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Lihat TV Display
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" style="margin-top:0.25rem">
                    @csrf
                    <button type="submit" class="sidebar-link logout-link" style="width:100%;border:none;background:none;cursor:pointer">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main style="flex:1;margin-left:260px;display:flex;flex-direction:column;min-height:100vh">
            <!-- Top Header -->
            <header class="top-header">
                <div>
                    <h1>@yield('title', 'Dashboard')</h1>
                    <p>@yield('subtitle', '')</p>
                </div>
                <div class="user">
                    <span class="user-name">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                </div>
            </header>

            <!-- Content -->
            <div style="flex:1;padding:1.5rem 2rem" class="fade-in">
                @if(session('success'))
                    <div class="alert alert-success">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 15A7 7 0 118 1a7 7 0 010 14zm0 1A8 8 0 108 0a8 8 0 000 16z"/><path d="M10.97 4.97a.235.235 0 00-.02.022L7.477 9.417 5.384 7.323a.75.75 0 00-1.06 1.06L6.97 11.03a.75.75 0 001.079-.02l3.992-4.99a.75.75 0 00-1.071-1.05z"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 15A7 7 0 118 1a7 7 0 010 14zm0 1A8 8 0 108 0a8 8 0 000 16z"/><path d="M7.002 11a1 1 0 112 0 1 1 0 01-2 0zM7.1 4.995a.905.905 0 111.8 0l-.35 3.507a.552.552 0 01-1.1 0L7.1 4.995z"/></svg>
                        <div>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
