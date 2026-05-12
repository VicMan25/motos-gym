@extends('layouts.app')

@section('content')

<div class="mb-4">
    <a href="/motocicletas" class="text-muted text-decoration-none small">
        <i class="bi bi-arrow-left me-1"></i>Volver a Motocicletas
    </a>
    <h1 class="page-title mt-2 mb-0">Nueva Motocicleta</h1>
</div>

<div class="card" style="max-width:800px;">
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

        <form method="POST" action="/motocicletas" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Marca <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-tag"></i></span>
                        <input type="text" name="marca" class="form-control"
                               value="{{ old('marca') }}" placeholder="Ej: Honda, Yamaha..." required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Modelo <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-bicycle"></i></span>
                        <input type="text" name="modelo" class="form-control"
                               value="{{ old('modelo') }}" placeholder="Ej: CBR 600, FZ-25..." required>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Año <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                        <input type="number" name="anio" class="form-control"
                               value="{{ old('anio') }}" placeholder="{{ date('Y') }}"
                               min="1990" max="{{ date('Y') + 1 }}" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tipo <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-grid"></i></span>
                        <input type="text" name="tipo" class="form-control"
                               value="{{ old('tipo') }}" placeholder="Ej: Deportiva, Doble propósito..."
                               required>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Estado <span class="text-danger">*</span></label>
                    <select name="estado" class="form-select" required>
                        <option value="">Seleccionar...</option>
                        <option value="nueva"  {{ old('estado') == 'nueva'  ? 'selected' : '' }}>Nueva</option>
                        <option value="usada"  {{ old('estado') == 'usada'  ? 'selected' : '' }}>Usada</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Precio <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text fw-bold">$</span>
                        <input type="text" id="precio" name="precio" class="form-control"
                               value="{{ old('precio') }}" placeholder="0" required>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Fotos <span class="text-muted fw-normal">(opcional — puedes seleccionar varias a la vez)</span></label>
                    <input type="file" name="imagenes[]" id="imagenes" class="form-control" accept="image/*"
                           multiple onchange="previewImagenes(event)">
                    <div id="previewContainer" class="d-flex flex-wrap gap-2 mt-2"></div>
                    <p class="text-muted small mt-1 mb-0">JPG, PNG, WEBP — máx. 2 MB por foto</p>
                </div>
            </div>

            <hr class="my-4" style="border-color:#e2e8f0;">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-semibold px-4">
                    <i class="bi bi-check-circle me-1"></i>Guardar Motocicleta
                </button>
                <a href="/motocicletas" class="btn btn-outline-secondary">
                    <i class="bi bi-x me-1"></i>Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('precio').addEventListener('input', function () {
    let v = this.value.replace(/\./g, '').replace(/\D/g, '');
    this.value = v.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
});

function previewImagenes(event) {
    const container = document.getElementById('previewContainer');
    container.innerHTML = '';
    Array.from(event.target.files).forEach(file => {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.style.cssText = 'height:90px;width:130px;object-fit:cover;border-radius:8px;border:2px solid #e2e8f0;';
        container.appendChild(img);
    });
}
</script>
@endpush

@endsection
