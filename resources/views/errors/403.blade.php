<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso Denegado — Motos Gym</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
    </style>
</head>
<body>
<div class="text-center text-white px-4" style="max-width:480px;">
    <div style="font-size:5rem;margin-bottom:1rem;">🔒</div>
    <h1 class="fw-800 mb-2" style="font-size:4rem;font-weight:800;opacity:0.15;">403</h1>
    <h2 class="fw-bold mb-3" style="font-size:1.4rem;">Acceso denegado</h2>
    <p class="mb-4" style="color:rgba(255,255,255,0.6);">
        No tienes permiso para acceder a esta sección. Contacta al administrador si crees que esto es un error.
    </p>
    @auth
        <div class="mb-3">
            <span style="background:rgba(255,255,255,0.1);padding:0.35em 1em;border-radius:20px;font-size:0.82rem;color:rgba(255,255,255,0.7);">
                <i class="bi bi-person-circle me-1"></i>
                Sesión activa como: <strong>{{ Auth::user()->role_label }}</strong>
            </span>
        </div>
        <a href="/motocicletas" class="btn btn-light fw-semibold px-4">
            <i class="bi bi-arrow-left me-2"></i>Volver al inicio
        </a>
    @else
        <a href="/login" class="btn btn-light fw-semibold px-4">
            <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar sesión
        </a>
    @endauth
</div>
</body>
</html>
