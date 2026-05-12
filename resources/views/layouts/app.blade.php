<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Motos Gym — Sistema de Gestión</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background-color: #f1f5f9; }

        /* ── NAVBAR ────────────────────────────────── */
        .main-nav {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-bottom: 3px solid #3b82f6;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            padding: 0.55rem 0;
        }
        .main-nav .navbar-brand {
            font-weight: 800; font-size: 1.2rem; color: #fff;
            letter-spacing: -0.3px; text-decoration: none;
        }
        .nav-pill {
            color: rgba(255,255,255,0.72); padding: 0.38rem 0.85rem;
            border-radius: 8px; font-size: 0.84rem; font-weight: 500;
            text-decoration: none; transition: all 0.15s ease;
            display: inline-flex; align-items: center; gap: 5px;
            border: 1px solid transparent;
        }
        .nav-pill:hover  { color: #fff; background: rgba(255,255,255,0.1); }
        .nav-pill.active { color: #fff; background: rgba(59,130,246,0.22); border-color: rgba(59,130,246,0.35); }
        .nav-user { color: rgba(255,255,255,0.55); font-size: 0.8rem; font-weight: 500; }

        /* Role badges */
        .badge-role-admin    { background:#fef3c7; color:#92400e; }
        .badge-role-vendedor { background:#dbeafe; color:#1e40af; }
        .badge-role-gerente  { background:#dcfce7; color:#166534; }
        .role-badge {
            font-size: 0.68rem; font-weight: 700; padding: 0.2em 0.6em;
            border-radius: 12px; text-transform: uppercase; letter-spacing: 0.05em;
        }

        /* ── CARDS ────────────────────────────────── */
        .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(15,23,42,0.07); }

        /* ── STAT CARDS ──────────────────────────── */
        .stat-card {
            border-radius: 14px; border: none; overflow: hidden;
            position: relative; color: white; cursor: default;
        }
        .stat-body { padding: 1.3rem 1.5rem; position: relative; z-index: 1; }
        .stat-label { font-size: 0.73rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.09em; opacity: 0.82; }
        .stat-value { font-size: 2.1rem; font-weight: 800; line-height: 1.1; margin-top: 0.2rem; }
        .stat-icon {
            position: absolute; right: 1.1rem; top: 50%; transform: translateY(-50%);
            font-size: 4rem; opacity: 0.14; z-index: 0;
        }
        .stat-blue   { background: linear-gradient(135deg, #1e40af, #3b82f6); box-shadow: 0 4px 20px rgba(59,130,246,0.35); }
        .stat-green  { background: linear-gradient(135deg, #065f46, #10b981); box-shadow: 0 4px 20px rgba(16,185,129,0.3); }
        .stat-red    { background: linear-gradient(135deg, #991b1b, #ef4444); box-shadow: 0 4px 20px rgba(239,68,68,0.3); }
        .stat-violet { background: linear-gradient(135deg, #5b21b6, #8b5cf6); box-shadow: 0 4px 20px rgba(139,92,246,0.3); }
        .stat-amber  { background: linear-gradient(135deg, #92400e, #f59e0b); box-shadow: 0 4px 20px rgba(245,158,11,0.3); }
        .stat-teal   { background: linear-gradient(135deg, #0f766e, #14b8a6); box-shadow: 0 4px 20px rgba(20,184,166,0.3); }

        /* ── TABLES ───────────────────────────────── */
        .table-card { border-radius: 14px; overflow: hidden; box-shadow: 0 2px 16px rgba(15,23,42,0.07); }
        .table thead th {
            background: #1e293b; color: rgba(255,255,255,0.88);
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.08em; padding: 0.85rem 1rem; border: none;
        }
        .table tbody td { padding: 0.8rem 1rem; vertical-align: middle; border-color: #f1f5f9; }
        .table tbody tr:hover { background-color: #f8fafc; }

        /* ── FORMS ────────────────────────────────── */
        .form-label { font-weight: 600; font-size: 0.83rem; color: #374151; margin-bottom: 0.3rem; }
        .form-control, .form-select {
            border-radius: 9px; border: 1.5px solid #e2e8f0; font-size: 0.9rem;
            padding: 0.52rem 0.85rem; transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-control:focus, .form-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.13); }
        .input-group-text { background: #f8fafc; border: 1.5px solid #e2e8f0; border-right: none; color: #94a3b8; }
        .input-group .form-control { border-left: none; }

        /* ── ALERTS ───────────────────────────────── */
        .alert-success { background: #f0fdf4; border: none; border-left: 4px solid #10b981; color: #065f46; border-radius: 10px; }
        .alert-danger  { background: #fef2f2; border: none; border-left: 4px solid #ef4444; color: #7f1d1d; border-radius: 10px; }
        .alert-warning { background: #fffbeb; border: none; border-left: 4px solid #f59e0b; color: #92400e; border-radius: 10px; }
        .alert-info    { background: #eff6ff; border: none; border-left: 4px solid #3b82f6; color: #1e40af; border-radius: 10px; }

        /* ── PAGE HEADER ─────────────────────────── */
        .page-title { font-size: 1.55rem; font-weight: 800; color: #0f172a; }

        /* ── SEARCH SECTION ─────────────────────── */
        .search-section {
            background: white; border-radius: 14px;
            padding: 1rem 1.25rem; margin-bottom: 1.2rem;
            box-shadow: 0 2px 12px rgba(15,23,42,0.06);
        }

        /* ── BADGES ───────────────────────────────── */
        .badge { border-radius: 20px; font-weight: 600; font-size: 0.72rem; }

        /* ── BUTTONS ──────────────────────────────── */
        .btn-sm { font-size: 0.8rem; padding: 0.3rem 0.65rem; border-radius: 7px; }
        .btn-primary { background: #1e40af; border-color: #1e40af; }
        .btn-primary:hover { background: #1e3a8a; border-color: #1e3a8a; }

        /* ── EMPTY STATE ──────────────────────────── */
        .empty-state { padding: 3rem 1rem; text-align: center; color: #94a3b8; }
        .empty-state i { font-size: 3rem; display: block; margin-bottom: 0.75rem; }

        /* ── READONLY NOTICE ──────────────────────── */
        .readonly-notice {
            background: #eff6ff; border: 1px dashed #93c5fd; border-radius: 10px;
            padding: 0.6rem 1rem; font-size: 0.82rem; color: #1e40af;
            margin-bottom: 1rem;
        }

        /* ── FOOTER ───────────────────────────────── */
        .site-footer {
            background: #0f172a; color: rgba(255,255,255,0.38);
            text-align: center; padding: 1.2rem; margin-top: 3rem; font-size: 0.77rem;
        }
    </style>
</head>
<body>

@php $user = Auth::user(); @endphp

<nav class="navbar navbar-expand-lg main-nav">
    <div class="container">
        <a class="navbar-brand" href="/motocicletas">
            <i class="bi bi-bicycle me-2"></i>Motos Gym
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <div class="navbar-nav me-auto gap-1 mt-2 mt-lg-0">

                {{-- Motocicletas: todos ven --}}
                <a href="/motocicletas" class="nav-pill {{ request()->is('motocicletas*') ? 'active' : '' }}">
                    <i class="bi bi-bicycle"></i> Motocicletas
                </a>

                {{-- Clientes: todos ven --}}
                <a href="/clientes" class="nav-pill {{ request()->is('clientes*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Clientes
                </a>

                {{-- Ventas: todos ven --}}
                <a href="/ventas" class="nav-pill {{ request()->is('ventas*') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i> Ventas
                </a>

                {{-- Historial: todos ven --}}
                <a href="/historial" class="nav-pill {{ request()->is('historial*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Historial
                </a>

                {{-- Reportes: admin y gerente --}}
                @if($user->canViewReports())
                    <a href="/reportes" class="nav-pill {{ request()->is('reportes*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-line"></i> Reportes
                    </a>
                @endif

                {{-- Usuarios: solo admin --}}
                @if($user->isAdmin())
                    <a href="/usuarios" class="nav-pill {{ request()->is('usuarios*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i> Usuarios
                    </a>
                @endif

            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="d-none d-lg-flex flex-column align-items-end">
                    <span class="nav-user">
                        <i class="bi bi-person-circle me-1"></i>{{ $user->name ?? 'Usuario' }}
                    </span>
                    <span class="role-badge badge-role-{{ $user->role }}">
                        {{ $user->role_label }}
                    </span>
                </div>
                <form action="/logout" method="POST" class="d-inline ms-2">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">
                        <i class="bi bi-box-arrow-right"></i> Salir
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    @yield('content')
</div>

<footer class="site-footer">
    <div class="container">
        <i class="bi bi-bicycle me-1"></i>
        Motos Gym &copy; {{ date('Y') }} — Sistema de Gestión de Motocicletas
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
