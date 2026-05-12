@extends('layouts.app')

@section('content')

<div class="mb-4">
    <a href="/clientes" class="text-muted text-decoration-none small">
        <i class="bi bi-arrow-left me-1"></i>Volver a Clientes
    </a>
    <h1 class="page-title mt-2 mb-0">
        {{ isset($cliente) ? 'Editar Cliente' : 'Nuevo Cliente' }}
    </h1>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-body p-4">

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <i class="bi bi-exclamation-circle me-2"></i>
                <strong>Por favor corrige los siguientes errores:</strong>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ isset($cliente) ? '/clientes/'.$cliente->id : '/clientes' }}">
            @csrf
            @if(isset($cliente)) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="nombre" class="form-control"
                               value="{{ old('nombre', $cliente->nombre ?? '') }}"
                               placeholder="Nombre del cliente" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Número de Cédula <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                        <input type="text" name="cedula" class="form-control"
                               value="{{ old('cedula', $cliente->cedula ?? '') }}"
                               placeholder="Ej: 1234567890" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Teléfono <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                        <input type="text" name="telefono" class="form-control"
                               value="{{ old('telefono', $cliente->telefono ?? '') }}"
                               placeholder="Ej: 3001234567" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Dirección <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" name="direccion" class="form-control"
                               value="{{ old('direccion', $cliente->direccion ?? '') }}"
                               placeholder="Dirección de residencia" required>
                    </div>
                </div>
            </div>

            <hr class="my-4" style="border-color:#e2e8f0;">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-semibold px-4">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ isset($cliente) ? 'Actualizar' : 'Guardar Cliente' }}
                </button>
                <a href="/clientes" class="btn btn-outline-secondary">
                    <i class="bi bi-x me-1"></i>Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
