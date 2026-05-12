<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Motos Gym — Acceso</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1e3a5f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-wrap { width: 100%; max-width: 460px; padding: 0 1rem; }

        .brand-icon { font-size: 3.5rem; display: block; line-height: 1; }
        .brand-name { font-size: 2rem; font-weight: 800; color: #fff; letter-spacing: -0.5px; }
        .brand-sub  { color: rgba(255,255,255,0.45); font-size: 0.88rem; }

        .auth-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 30px 70px rgba(0,0,0,0.45);
            overflow: hidden;
        }

        /* Tabs */
        .auth-tabs { border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
        .auth-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            border-radius: 0;
            color: #94a3b8;
            font-weight: 600;
            font-size: 0.88rem;
            padding: 0.9rem 1.5rem;
            transition: all 0.15s;
            background: none;
        }
        .auth-tabs .nav-link:hover { color: #475569; }
        .auth-tabs .nav-link.active {
            color: #1e3a5f;
            border-bottom-color: #3b82f6;
            background: white;
        }

        .tab-pane .inner { padding: 1.75rem 2rem 2rem; }

        .form-label { font-weight: 600; font-size: 0.82rem; color: #374151; margin-bottom: 0.3rem; }
        .form-control {
            border-radius: 9px; border: 1.5px solid #e2e8f0;
            font-size: 0.9rem; padding: 0.55rem 0.85rem;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.14);
        }
        .input-group-text {
            background: #f8fafc; border: 1.5px solid #e2e8f0;
            border-right: none; color: #94a3b8;
            border-radius: 9px 0 0 9px;
        }
        .input-group .form-control { border-left: none; }
        .btn-toggle-pass {
            border: 1.5px solid #e2e8f0; border-left: none;
            background: #f8fafc; color: #94a3b8;
            border-radius: 0 9px 9px 0;
            padding: 0 0.75rem;
        }
        .btn-toggle-pass:hover { background: #f1f5f9; color: #475569; }

        .btn-submit {
            background: linear-gradient(135deg, #1e3a5f, #2563eb);
            border: none; border-radius: 9px;
            font-weight: 700; font-size: 0.9rem;
            padding: 0.65rem; color: white;
            transition: opacity 0.15s, transform 0.1s;
        }
        .btn-submit:hover { opacity: 0.92; color: white; transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(0); }

        .alert {
            border-radius: 9px; font-size: 0.86rem;
            padding: 0.65rem 1rem; margin-bottom: 1.2rem;
        }
        .alert-danger  { background: #fef2f2; border: none; border-left: 4px solid #ef4444; color: #7f1d1d; }
        .alert-success { background: #f0fdf4; border: none; border-left: 4px solid #10b981; color: #065f46; }

        .link-muted { color: #94a3b8; font-size: 0.81rem; text-decoration: none; }
        .link-muted:hover { color: #475569; }

        .divider { border-color: #e2e8f0; margin: 1.25rem 0; }
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="text-center mb-4">
        <span class="brand-icon">🏍️</span>
        <div class="brand-name mt-2">Motos Gym</div>
        <div class="brand-sub">Sistema de Gestión de Motocicletas</div>
    </div>

    <div class="card auth-card">
        <ul class="nav auth-tabs" id="authTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-login-btn"
                        data-bs-toggle="tab" data-bs-target="#tab-login"
                        type="button" role="tab">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Iniciar Sesión
                </button>
            </li>
            
        </ul>

        <div class="tab-content">

            {{-- ── TAB: INICIAR SESIÓN ─────────────────────── --}}
            <div class="tab-pane fade show active" id="tab-login" role="tabpanel">
                <div class="inner">

                    @if ($errors->login->any())
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->login->first() }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="/login">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Correo electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control"
                                       value="{{ old('email') }}" placeholder="correo@ejemplo.com" autofocus required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="loginPass"
                                       class="form-control" placeholder="••••••••" required>
                                <button type="button" class="btn btn-toggle-pass"
                                        onclick="togglePass('loginPass','loginEye')">
                                    <i class="bi bi-eye" id="loginEye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label text-muted" style="font-size:0.82rem" for="remember">
                                    Recordarme
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-submit w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Ingresar al Sistema
                        </button>
                    </form>
                </div>
            </div>

            {{-- ── TAB: CREAR CUENTA ───────────────────────── --}}
            <div class="tab-pane fade" id="tab-register" role="tabpanel">
                <div class="inner">

                    @if ($errors->register->any())
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->register->first() }}
                        </div>
                    @endif

                    <form method="POST" action="/register">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nombre completo</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" class="form-control"
                                       value="{{ old('name') }}" placeholder="Tu nombre completo" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control"
                                       value="{{ old('email') }}" placeholder="correo@ejemplo.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="regPass"
                                       class="form-control" placeholder="Mínimo 6 caracteres" required>
                                <button type="button" class="btn btn-toggle-pass"
                                        onclick="togglePass('regPass','regEye')">
                                    <i class="bi bi-eye" id="regEye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Confirmar contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password_confirmation"
                                       class="form-control" placeholder="Repite la contraseña" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-submit w-100 py-2">
                            <i class="bi bi-person-check me-1"></i>Crear Cuenta
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}

// Auto-switch to register tab if registration had errors
@if ($errors->register->any())
    document.addEventListener('DOMContentLoaded', function () {
        bootstrap.Tab.getOrCreateInstance(document.getElementById('tab-register-btn')).show();
    });
@endif
</script>
</body>
</html>
