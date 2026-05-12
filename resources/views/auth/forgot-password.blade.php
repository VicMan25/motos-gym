<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Motos Gym - Recuperar Contraseña</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-wrapper { width: 100%; max-width: 420px; }
    </style>
</head>
<body>
<div class="card-wrapper px-3">
    <div class="text-center mb-4">
        <div style="font-size:3rem">🏍️</div>
        <h2 class="text-white fw-bold">Motos Gym</h2>
    </div>

    <div class="card shadow-lg border-0">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-1">Recuperar Contraseña</h5>
            <p class="text-muted small mb-4">
                Ingresa tu correo y te enviaremos un enlace para restablecer tu contraseña.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <i class="bi bi-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success py-2">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="/forgot-password">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold">Correo electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" placeholder="correo@ejemplo.com" autofocus required>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">
                    <i class="bi bi-send"></i> Enviar enlace
                </button>
            </form>

            <hr class="my-3">
            <div class="text-center">
                <a href="/login" class="text-muted small">
                    <i class="bi bi-arrow-left"></i> Volver al inicio de sesión
                </a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
