@extends('layouts.app')

@section('content')

<div class="mb-4">
    <a href="/usuarios" class="text-muted text-decoration-none small">
        <i class="bi bi-arrow-left me-1"></i>Volver a Usuarios
    </a>
    <h1 class="page-title mt-2 mb-0">Editar Usuario</h1>
    <p class="text-muted small mt-1">{{ $usuario->name }}</p>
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

        <form method="POST" action="/usuarios/{{ $usuario->id }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $usuario->name) }}" required>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $usuario->email) }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Nueva contraseña
                        <span class="text-muted fw-normal">(dejar vacío para no cambiar)</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="editPass"
                               class="form-control" placeholder="Mín. 6 caracteres">
                        <button type="button" class="btn btn-outline-secondary"
                                onclick="toggle('editPass','editEye')">
                            <i class="bi bi-eye" id="editEye"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Confirmar contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password_confirmation"
                               class="form-control" placeholder="Repetir nueva contraseña">
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Rol <span class="text-danger">*</span></label>
                    @if($usuario->id === Auth::id())
                        <div class="alert alert-warning py-2 mb-2">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            No puedes cambiar tu propio rol.
                        </div>
                        <input type="hidden" name="role" value="{{ $usuario->role }}">
                        <select class="form-select" disabled>
                            <option selected>{{ $usuario->role_label }}</option>
                        </select>
                    @else
                        <select name="role" class="form-select" required>
                            <option value="admin"    {{ old('role', $usuario->role) === 'admin'    ? 'selected' : '' }}>
                                🛡️ Administrador — control total + inventario
                            </option>
                            <option value="vendedor" {{ old('role', $usuario->role) === 'vendedor' ? 'selected' : '' }}>
                                🛒 Vendedor — ventas, clientes y abonos
                            </option>
                            <option value="gerente"  {{ old('role', $usuario->role) === 'gerente'  ? 'selected' : '' }}>
                                📊 Gerente — reportes y métricas (solo lectura)
                            </option>
                        </select>
                    @endif
                </div>
            </div>

            <hr class="my-4" style="border-color:#e2e8f0;">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-semibold px-4">
                    <i class="bi bi-check-circle me-1"></i>Guardar Cambios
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
