@extends('layouts.app')

@section('content')

@php $user = Auth::user(); @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title mb-0"><i class="bi bi-cart3 me-2 text-primary"></i>Ventas</h1>
        <p class="text-muted small mb-0 mt-1">Registro de transacciones</p>
    </div>
    @if($user->canManageSales())
        <a href="/ventas/create" class="btn btn-primary fw-semibold">
            <i class="bi bi-cart-plus me-1"></i>Nueva Venta
        </a>
    @endif
</div>

@if($user->isGerente())
    <div class="readonly-notice">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Modo gerente:</strong> para reportes detallados visita la sección
        <a href="/reportes" class="fw-semibold">Reportes</a>.
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-check-circle-fill fs-5"></i><span>{{ session('success') }}</span>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-exclamation-circle-fill fs-5"></i><span>{{ session('error') }}</span>
    </div>
@endif

{{-- Tarjetas estadísticas --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-3">
        <div class="stat-card stat-blue">
            <i class="bi bi-receipt stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Total Ventas</div>
                <div class="stat-value">{{ $ventas->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card stat-green">
            <i class="bi bi-calendar-check stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Ventas del Mes</div>
                <div class="stat-value">{{ $ventasMes }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card stat-violet">
            <i class="bi bi-cash-stack stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Ingresos del Mes</div>
                <div class="stat-value" style="font-size:1.4rem">${{ number_format($ingresosMes, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card stat-red">
            <i class="bi bi-exclamation-triangle stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Con Deuda</div>
                <div class="stat-value">{{ $deudores->count() }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Panel deudores --}}
@if ($deudores->count() > 0)
<div class="card mb-4" style="border-left:4px solid #ef4444;">
    <div class="card-body py-3">
        <h6 class="fw-bold text-danger mb-3">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Clientes con saldo pendiente
        </h6>
        <div class="row g-2">
            @foreach ($deudores as $d)
                <div class="col-md-6 col-lg-4">
                    <div class="d-flex justify-content-between align-items-center bg-danger bg-opacity-5 rounded-3 px-3 py-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-danger bg-opacity-15 text-danger rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:32px;height:32px;font-size:0.8rem;font-weight:700;flex-shrink:0;">
                                {{ strtoupper(substr($d->cliente->nombre, 0, 1)) }}
                            </div>
                            <span class="fw-semibold small">{{ $d->cliente->nombre }}</span>
                        </div>
                        <span class="text-danger fw-bold small">${{ number_format($d->saldo, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Tabla ventas --}}
<div class="table-card">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Motocicleta</th>
                <th>Precio</th>
                <th>Fecha</th>
                <th>Tipo Pago</th>
                <th>Saldo</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ventas as $venta)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:32px;height:32px;font-size:0.8rem;font-weight:700;flex-shrink:0;">
                                {{ strtoupper(substr($venta->cliente->nombre, 0, 1)) }}
                            </div>
                            <span class="fw-semibold small">{{ $venta->cliente->nombre }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="fw-semibold">{{ $venta->motocicleta->marca }}</span>
                        <span class="text-muted small"> {{ $venta->motocicleta->modelo }}</span>
                    </td>
                    <td class="fw-bold text-success">
                        ${{ number_format($venta->precio, 0, ',', '.') }}
                    </td>
                    <td class="text-muted small">
                        {{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y') }}
                    </td>
                    <td>
                        @if($venta->tipo_pago === 'contado')
                            <span class="badge" style="background:#dbeafe;color:#1e40af;padding:0.35em 0.7em;">Contado</span>
                        @else
                            <span class="badge" style="background:#fef3c7;color:#92400e;padding:0.35em 0.7em;">Crédito</span>
                        @endif
                    </td>
                    <td>
                        @if($venta->saldo > 0)
                            <span class="text-danger fw-bold small">${{ number_format($venta->saldo, 0, ',', '.') }}</span>
                        @else
                            <span class="badge" style="background:#dcfce7;color:#166534;padding:0.35em 0.75em;">
                                <i class="bi bi-check-circle me-1"></i>Pagado
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        {{-- Eliminar: solo admin --}}
                        @if($user->isAdmin())
                            <form action="/ventas/{{ $venta->id }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar esta venta?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm me-1" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endif

                        {{-- Abonar: admin y vendedor --}}
                        @if($user->canManageSales() && $venta->saldo > 0)
                            <button class="btn btn-sm btn-success me-1" title="Registrar Abono"
                                    data-bs-toggle="modal" data-bs-target="#abonoModal{{ $venta->id }}">
                                <i class="bi bi-cash"></i>
                            </button>
                        @endif

                        {{-- Historial: todos --}}
                        <button class="btn btn-sm btn-outline-secondary" title="Ver Historial"
                                data-bs-toggle="modal" data-bs-target="#historialModal{{ $venta->id }}">
                            <i class="bi bi-clock-history"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-cart-x"></i>
                            <p>No hay ventas registradas aún.</p>
                            @if($user->canManageSales())
                                <a href="/ventas/create" class="btn btn-sm btn-primary mt-1">
                                    <i class="bi bi-cart-plus me-1"></i>Registrar primera venta
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modales --}}
@foreach ($ventas as $venta)
    {{-- Modal Abono --}}
    @if($user->canManageSales())
    <div class="modal fade" id="abonoModal{{ $venta->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0" style="border-radius:16px;overflow:hidden;">
                <form action="{{ route('abonos.store') }}" method="POST">
                    @csrf
                    <div class="modal-header" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                        <h6 class="modal-title fw-bold">
                            <i class="bi bi-cash-coin me-2 text-success"></i>Registrar Abono
                        </h6>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" name="venta_id" value="{{ $venta->id }}">

                        {{-- Info venta --}}
                        <div class="mb-4 p-3 rounded-3" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Cliente</span>
                                <span class="fw-semibold small">{{ $venta->cliente->nombre }}</span>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <span class="text-muted small">Saldo pendiente</span>
                                <span class="fw-bold text-danger">${{ number_format($venta->saldo, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        {{-- Tipo de pago --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold mb-2">Tipo de pago</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check tipo-abono-radio"
                                       name="tipo_abono" id="tipoEfectivo{{ $venta->id }}"
                                       value="efectivo" checked>
                                <label class="btn btn-outline-success" for="tipoEfectivo{{ $venta->id }}">
                                    <i class="bi bi-cash me-2"></i>Efectivo
                                </label>
                                <input type="radio" class="btn-check tipo-abono-radio"
                                       name="tipo_abono" id="tipoMoto{{ $venta->id }}"
                                       value="moto">
                                <label class="btn btn-outline-primary" for="tipoMoto{{ $venta->id }}">
                                    <i class="bi bi-bicycle me-2"></i>Motocicleta
                                </label>
                            </div>
                        </div>

                        {{-- Efectivo --}}
                        <div class="sec-efectivo">
                            <label class="form-label">Monto del abono</label>
                            <div class="input-group">
                                <span class="input-group-text fw-bold">$</span>
                                <input type="text" name="monto" class="form-control monto"
                                       placeholder="0" required>
                            </div>
                        </div>

                        {{-- Motocicleta --}}
                        <div class="sec-moto d-none">
                            <div class="rounded-3 p-2 mb-3 small"
                                 style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;">
                                <i class="bi bi-info-circle me-1"></i>
                                La moto ingresará al inventario con el valor acordado como abono.
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Marca <span class="text-danger">*</span></label>
                                    <input type="text" name="moto_marca"
                                           class="form-control form-control-sm moto-field"
                                           placeholder="Ej: Honda">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Modelo <span class="text-danger">*</span></label>
                                    <input type="text" name="moto_modelo"
                                           class="form-control form-control-sm moto-field"
                                           placeholder="Ej: CBR 250">
                                </div>
                                <div class="col-4">
                                    <label class="form-label small fw-semibold">Año <span class="text-danger">*</span></label>
                                    <input type="number" name="moto_anio"
                                           class="form-control form-control-sm moto-field"
                                           placeholder="{{ date('Y') }}"
                                           min="1990" max="{{ date('Y') + 1 }}">
                                </div>
                                <div class="col-4">
                                    <label class="form-label small fw-semibold">Tipo <span class="text-danger">*</span></label>
                                    <input type="text" name="moto_tipo"
                                           class="form-control form-control-sm moto-field"
                                           placeholder="Ej: Deportiva">
                                </div>
                                <div class="col-4">
                                    <label class="form-label small fw-semibold">Estado <span class="text-danger">*</span></label>
                                    <select name="moto_estado" class="form-select form-select-sm">
                                        <option value="usada">Usada</option>
                                        <option value="nueva">Nueva</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Valor acordado <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text fw-bold">$</span>
                                        <input type="text" name="moto_valor"
                                               class="form-control moto-valor moto-field"
                                               placeholder="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success fw-semibold">
                            <i class="bi bi-check-circle me-1"></i>Guardar Abono
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Historial --}}
    <div class="modal fade" id="historialModal{{ $venta->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius:16px;overflow:hidden;">
                <div class="modal-header" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                    <h6 class="modal-title fw-bold">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Historial de Abonos
                    </h6>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">
                        <i class="bi bi-person me-1"></i><strong>{{ $venta->cliente->nombre }}</strong> —
                        {{ $venta->motocicleta->marca }} {{ $venta->motocicleta->modelo }}
                    </p>
                    @if ($venta->abonos->count() > 0)
                        <div class="d-flex flex-column gap-2">
                            @foreach ($venta->abonos->sortByDesc('fecha') as $abono)
                                <div class="d-flex justify-content-between align-items-center px-3 py-2 rounded-3"
                                     style="background:#f8fafc;border:1px solid #e2e8f0;">
                                    <div>
                                        <div class="fw-semibold text-success small">${{ number_format($abono->monto, 0, ',', '.') }}</div>
                                        <div class="text-muted" style="font-size:0.75rem;">
                                            {{ \Carbon\Carbon::parse($abono->fecha)->format('d/m/Y') }}
                                        </div>
                                        @if(($abono->tipo ?? 'efectivo') === 'moto')
                                            <span class="badge mt-1" style="background:#eff6ff;color:#1d4ed8;font-size:0.68rem;">
                                                <i class="bi bi-bicycle me-1"></i>En moto
                                                @if($abono->motocicleta)
                                                    — {{ $abono->motocicleta->marca }} {{ $abono->motocicleta->modelo }}
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                    @if(($abono->tipo ?? 'efectivo') === 'moto')
                                        <i class="bi bi-bicycle text-primary opacity-50 fs-5"></i>
                                    @else
                                        <i class="bi bi-cash-coin text-success opacity-50 fs-5"></i>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-3 pt-3 border-top d-flex justify-content-between">
                            <span class="text-muted small fw-semibold">Total abonado</span>
                            <span class="fw-bold text-success">${{ number_format($venta->abonos->sum('monto'), 0, ',', '.') }}</span>
                        </div>
                    @else
                        <div class="text-center py-3 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            <span class="small">No hay abonos registrados.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endforeach

@push('scripts')
<script>
// Formato de miles
function formatMiles(input) {
    let v = input.value.replace(/\./g, '').replace(/\D/g, '');
    input.value = v.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}
document.querySelectorAll('.monto, .moto-valor').forEach(input => {
    input.addEventListener('input', function () { formatMiles(this); });
});

// Toggle tipo de abono
document.querySelectorAll('.tipo-abono-radio').forEach(function(radio) {
    radio.addEventListener('change', function() {
        const form      = this.closest('form');
        const secEfect  = form.querySelector('.sec-efectivo');
        const secMoto   = form.querySelector('.sec-moto');
        const montoInp  = form.querySelector('[name="monto"]');
        const motoFields = form.querySelectorAll('.moto-field');

        if (this.value === 'moto') {
            secEfect.classList.add('d-none');
            secMoto.classList.remove('d-none');
            if (montoInp) montoInp.removeAttribute('required');
            motoFields.forEach(f => f.setAttribute('required', ''));
        } else {
            secEfect.classList.remove('d-none');
            secMoto.classList.add('d-none');
            if (montoInp) montoInp.setAttribute('required', '');
            motoFields.forEach(f => f.removeAttribute('required'));
        }
    });
});

// Reset al abrir el modal
document.querySelectorAll('[id^="abonoModal"]').forEach(function(modal) {
    modal.addEventListener('show.bs.modal', function() {
        const efectivoRadio = this.querySelector('input[value="efectivo"].tipo-abono-radio');
        if (efectivoRadio) {
            efectivoRadio.checked = true;
            efectivoRadio.dispatchEvent(new Event('change'));
        }
        this.querySelectorAll('.moto-field').forEach(f => {
            if (f.tagName === 'SELECT') f.selectedIndex = 0;
            else f.value = '';
        });
        const montoInp = this.querySelector('[name="monto"]');
        if (montoInp) montoInp.value = '';
    });
});
</script>
@endpush

@endsection
