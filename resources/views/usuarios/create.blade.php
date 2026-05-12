@extends('layouts.app')

@section('content')

<div class="mb-4">
    <a href="/usuarios" class="text-muted text-decoration-none small">
        <i class="bi bi-arrow-left me-1"></i>Volver a Usuarios
    </a>
    <h1 class="page-title mt-2 mb-0">Nuevo Usuario</h1>
</div>

<div class="card" style="max-width:580px;">
    <div class="card-body p-4">

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <i class="bi bi-exclamation-circle me-2"></i>
                <strong>Corrige los siguientes errores:</strong>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/usuarios">
            @csrf

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}" placeholder="Nombre del usuario" required>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" placeholder="correo@ejemplo.com" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Contraseña <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="newPass"
                               class="form-control" placeholder="Mín. 6 caracteres" required>
                        <button type="button" class="btn btn-outline-secondary"
                                onclick="toggle('newPass','newEye')">
                            <i class="bi bi-eye" id="newEye"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Confirmar contraseña <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password_confirmation"
                               class="form-control" placeholder="Repite la contraseña" required>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Rol <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <option value="">Seleccionar rol...</option>
                        <option value="admin"    {{ old('role') === 'admin'    ? 'selected' : '' }}>
                            🛡️ Administrador — control total + inventario
                        </option>
                        <option value="vendedor" {{ old('role') === 'vendedor' ? 'selected' : '' }}>
                            🛒 Vendedor — ventas, clientes y abonos
                        </option>
                        <option value="gerente"  {{ old('role') === 'gerente'  ? 'selected' : '' }}>
                            📊 Gerente — reportes y métricas (solo lectura)
                        </option>
                    </select>
                </div>
            </div>

            <hr class="my-4" style="border-color:#e2e8f0;">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-semibold px-4">
                    <i class="bi bi-person-check me-1"></i>Crear Usuario
                </button>
                <a href="/usuarios" class="btn btn-outline-secondary">
                    <i class="bi bi-x me-1"></i>Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggle(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    input.type  = input.type === 'password' ? 'text' : 'password';
    icon.classList.toggle('bi-eye');
    icon.classList.toggle('bi-eye-slash');
}
</script>
@endpush

@endsection
