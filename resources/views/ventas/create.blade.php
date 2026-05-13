@extends('layouts.app')

@section('content')

<div class="mb-4">
    <a href="/ventas" class="text-muted text-decoration-none small">
        <i class="bi bi-arrow-left me-1"></i>Volver a Ventas
    </a>
    <h1 class="page-title mt-2 mb-0">Nueva Venta</h1>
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

        <form method="POST" action="/ventas">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Cliente <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <select name="cliente_id" class="form-select" required>
                            <option value="">Seleccione un cliente...</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Motocicleta disponible <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-bicycle"></i></span>
                        <select name="motocicleta_id" id="moto" class="form-select" required>
                            <option value="">Seleccione una moto...</option>
                            @foreach ($motocicletas as $moto)
                                <option value="{{ $moto->id }}" data-precio="{{ $moto->precio }}"
                                        {{ old('motocicleta_id') == $moto->id ? 'selected' : '' }}>
                                    {{ $moto->marca }} {{ $moto->modelo }} ({{ $moto->anio }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Fecha de venta <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                        <input type="date" name="fecha" class="form-control"
                               value="{{ old('fecha', date('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Precio
                        <span class="text-muted fw-normal small">(doble clic para editar)</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text fw-bold">$</span>
                        <input type="text" name="precio" id="precio" class="form-control"
                               value="{{ old('precio') }}" readonly placeholder="Selecciona una moto">
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tipo de pago <span class="text-danger">*</span></label>
                    <select name="tipo_pago" class="form-select" id="tipo_pago" required>
                        <option value="contado" {{ old('tipo_pago', 'contado') == 'contado' ? 'selected' : '' }}>
                            Contado (pago completo)
                        </option>
                        <option value="credito" {{ old('tipo_pago') == 'credito' ? 'selected' : '' }}>
                            Crédito (cuotas)
                        </option>
                    </select>
                </div>

                {{-- Sección abono inicial (solo crédito) --}}
                <div class="col-12" id="seccion_abono" style="display:{{ old('tipo_pago') == 'credito' ? 'block' : 'none' }};">
                    <hr class="my-2" style="border-color:#e2e8f0;">
                    <p class="fw-semibold mb-3">Abono inicial</p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Tipo de abono</label>
                            <select name="tipo_abono" id="tipo_abono" class="form-select">
                                <option value="efectivo" {{ old('tipo_abono', 'efectivo') == 'efectivo' ? 'selected' : '' }}>
                                    Efectivo
                                </option>
                                <option value="moto" {{ old('tipo_abono') == 'moto' ? 'selected' : '' }}>
                                    Moto (parte de pago)
                                </option>
                            </select>
                        </div>

                        {{-- Abono en efectivo --}}
                        <div class="col-md-6" id="campo_abono_efectivo"
                             style="display:{{ old('tipo_abono') == 'moto' ? 'none' : 'block' }};">
                            <label class="form-label">Monto del abono</label>
                            <div class="input-group">
                                <span class="input-group-text fw-bold">$</span>
                                <input type="text" name="abono" id="abono" class="form-control"
                                       value="{{ old('abono') }}" placeholder="Monto del primer abono">
                            </div>
                        </div>
                    </div>

                    {{-- Datos de la moto como pago --}}
                    <div id="campo_abono_moto" style="display:{{ old('tipo_abono') == 'moto' ? 'block' : 'none' }};">
                        <div class="row g-3 mt-1">
                            <div class="col-md-4">
                                <label class="form-label">Marca <span class="text-danger">*</span></label>
                                <input type="text" name="moto_marca" class="form-control"
                                       value="{{ old('moto_marca') }}" placeholder="Ej: Yamaha">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Modelo <span class="text-danger">*</span></label>
                                <input type="text" name="moto_modelo" class="form-control"
                                       value="{{ old('moto_modelo') }}" placeholder="Ej: FZ25">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Año <span class="text-danger">*</span></label>
                                <input type="number" name="moto_anio" class="form-control"
                                       value="{{ old('moto_anio') }}" placeholder="{{ date('Y') }}"
                                       min="1990" max="{{ date('Y') + 1 }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tipo <span class="text-danger">*</span></label>
                                <input type="text" name="moto_tipo" class="form-control"
                                       value="{{ old('moto_tipo') }}" placeholder="Ej: Deportiva">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Estado <span class="text-danger">*</span></label>
                                <select name="moto_estado" class="form-select">
                                    <option value="nueva"  {{ old('moto_estado') == 'nueva'  ? 'selected' : '' }}>Nueva</option>
                                    <option value="usada"  {{ old('moto_estado', 'usada') == 'usada'  ? 'selected' : '' }}>Usada</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Valor de la moto <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold">$</span>
                                    <input type="text" name="moto_valor" id="moto_valor" class="form-control"
                                           value="{{ old('moto_valor') }}" placeholder="Valor como pago">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4" style="border-color:#e2e8f0;">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-semibold px-4">
                    <i class="bi bi-check-circle me-1"></i>Registrar Venta
                </button>
                <a href="/ventas" class="btn btn-outline-secondary">
                    <i class="bi bi-x me-1"></i>Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const inputPrecio = document.getElementById('precio');

document.getElementById('precio').addEventListener('input', function () {
    let v = this.value.replace(/\./g, '').replace(/\D/g, '');
    this.value = v.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
});

document.getElementById('tipo_pago').addEventListener('change', function () {
    document.getElementById('seccion_abono').style.display = this.value === 'credito' ? 'block' : 'none';
});

document.getElementById('tipo_abono').addEventListener('change', function () {
    const esMoto = this.value === 'moto';
    document.getElementById('campo_abono_efectivo').style.display = esMoto ? 'none' : 'block';
    document.getElementById('campo_abono_moto').style.display     = esMoto ? 'block' : 'none';
    if (esMoto) document.getElementById('abono').value = '';
});

document.getElementById('moto').addEventListener('change', function () {
    const opt    = this.options[this.selectedIndex];
    const precio = opt.getAttribute('data-precio') || '';
    inputPrecio.value = precio ? new Intl.NumberFormat('es-CO').format(precio) : '';
});

inputPrecio.addEventListener('dblclick', function () {
    this.removeAttribute('readonly');
    this.focus();
});

document.getElementById('moto_valor').addEventListener('input', function () {
    let v = this.value.replace(/\./g, '').replace(/\D/g, '');
    this.value = v.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
});
</script>
@endpush

@endsection
