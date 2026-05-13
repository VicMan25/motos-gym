@extends('layouts.app')

@section('content')

@php $user = Auth::user(); @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title mb-0"><i class="bi bi-people me-2 text-primary"></i>Clientes</h1>
        <p class="text-muted small mb-0 mt-1">
            {{ $clientes->count() }} cliente(s)
            @if($search) — resultado: <strong>"{{ $search }}"</strong> @endif
        </p>
    </div>
    @if($user->canManageSales())
        <a href="/clientes/create" class="btn btn-primary fw-semibold">
            <i class="bi bi-person-plus me-1"></i>Nuevo Cliente
        </a>
    @endif
</div>

@if($user->isGerente())
    <div class="readonly-notice">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Modo gerente:</strong> acceso de consulta a la base de clientes.
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-check-circle-fill fs-5"></i><span>{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-exclamation-circle-fill fs-5"></i><span>{{ session('error') }}</span>
    </div>
@endif

{{-- Barra de búsqueda --}}
<div class="search-section">
    <form method="GET" action="/clientes" class="row g-2 align-items-end">
        <div class="col-md-8 col-lg-9">
            <label class="form-label mb-1">
                <i class="bi bi-search me-1 text-muted"></i>Buscar cliente
            </label>
            <input type="text" name="search" class="form-control"
                   placeholder="Nombre, cédula o teléfono..."
                   value="{{ $search ?? '' }}" autofocus>
        </div>
        <div class="col-md-4 col-lg-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill fw-semibold">
                <i class="bi bi-search me-1"></i>Buscar
            </button>
            @if($search)
                <a href="/clientes" class="btn btn-outline-secondary" title="Limpiar">
                    <i class="bi bi-x-circle"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabla --}}
<div class="table-card">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Cédula</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th class="text-center">Deuda</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($clientes as $i => $cliente)
                @php
                    $deudaTotal    = $cliente->ventas->sum('saldo');
                    $tieneDeuda    = $deudaTotal > 0;
                    $cantDeudas    = $cliente->ventas->count();
                @endphp
                <tr>
                    <td class="text-muted small">{{ $i + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                 style="width:34px;height:34px;font-size:0.85rem;flex-shrink:0;
                                        background:{{ $tieneDeuda ? '#fee2e2' : '#dbeafe' }};
                                        color:{{ $tieneDeuda ? '#991b1b' : '#1e40af' }};">
                                {{ strtoupper(substr($cliente->nombre, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold text-dark">{{ $cliente->nombre }}</div>
                                @if($tieneDeuda)
                                    <div class="text-danger" style="font-size:0.72rem;font-weight:600;">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        {{ $cantDeudas }} deuda(s) pendiente(s)
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="text-muted">{{ $cliente->cedula }}</td>
                    <td>
                        <i class="bi bi-telephone text-muted me-1"></i>{{ $cliente->telefono }}
                    </td>
                    <td class="text-muted small">{{ $cliente->direccion }}</td>

                    {{-- Columna de deuda --}}
                    <td class="text-center">
                        @if($tieneDeuda)
                            <span class="fw-bold" style="color:#dc2626;font-size:0.88rem;">
                                ${{ number_format($deudaTotal, 0, ',', '.') }}
                            </span>
                        @else
                            <span class="badge" style="background:#dcfce7;color:#166534;padding:0.35em 0.75em;">
                                <i class="bi bi-check-circle me-1"></i>Al día
                            </span>
                        @endif
                    </td>

                    {{-- Acciones --}}
                    <td class="text-center" style="white-space:nowrap;">

                        {{-- Botón de abono: solo si tiene deuda y el rol puede abonar --}}
                        @if($tieneDeuda && $user->canManageSales())
                            <button class="btn btn-sm btn-success me-1"
                                    title="Registrar abono"
                                    data-bs-toggle="modal"
                                    data-bs-target="#abonoModal{{ $cliente->id }}">
                                <i class="bi bi-cash-coin"></i>
                            </button>
                        @endif

                        @if($user->canManageSales())
                            <a href="/clientes/{{ $cliente->id }}/edit"
                               class="btn btn-warning btn-sm me-1" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                        @endif

                        @if($user->isAdmin())
                            <form action="/clientes/{{ $cliente->id }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar al cliente {{ addslashes($cliente->nombre) }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-person-x"></i>
                            @if($search)
                                <p>No se encontraron clientes con <strong>"{{ $search }}"</strong>.</p>
                                <a href="/clientes" class="btn btn-sm btn-outline-secondary mt-1">Ver todos</a>
                            @else
                                <p>Aún no hay clientes registrados.</p>
                                @if($user->canManageSales())
                                    <a href="/clientes/create" class="btn btn-sm btn-primary mt-1">
                                        <i class="bi bi-person-plus me-1"></i>Agregar primero
                                    </a>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ── MODALES DE ABONO POR CLIENTE ──────────────────────────────── --}}
@foreach($clientes as $cliente)
    @if($cliente->ventas->count() > 0 && $user->canManageSales())
    @php $deudaTotal = $cliente->ventas->sum('saldo'); @endphp

    <div class="modal fade" id="abonoModal{{ $cliente->id }}" tabindex="-1"
         aria-labelledby="abonoLabel{{ $cliente->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered {{ $cliente->ventas->count() > 1 ? 'modal-lg' : '' }}">
            <div class="modal-content border-0" style="border-radius:18px;overflow:hidden;">

                {{-- Cabecera --}}
                <div class="modal-header border-0 px-4 pt-4 pb-2">
                    <div>
                        <h5 class="modal-title fw-bold" id="abonoLabel{{ $cliente->id }}">
                            <i class="bi bi-cash-coin me-2 text-success"></i>Registrar Abono
                        </h5>
                        <p class="text-muted small mb-0">{{ $cliente->nombre }}</p>
                    </div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
                </div>

                {{-- Resumen de deuda total --}}
                <div class="px-4 pb-2">
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 rounded-3"
                         style="background:#fef2f2;border:1px solid #fecaca;">
                        <span class="text-danger fw-semibold small">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Deuda total pendiente
                        </span>
                        <span class="fw-bold text-danger fs-6">
                            ${{ number_format($deudaTotal, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- Cuerpo: una sección por cada venta con saldo --}}
                <div class="modal-body px-4 pt-2 pb-4">

                    @if($cliente->ventas->count() > 1)
                        <p class="text-muted small mb-3">
                            <i class="bi bi-info-circle me-1"></i>
                            Este cliente tiene <strong>{{ $cliente->ventas->count() }} deudas activas</strong>.
                            Registra el abono en la que corresponda.
                        </p>
                    @endif

                    <div class="d-flex flex-column gap-3">
                        @foreach($cliente->ventas as $venta)
                            <div class="rounded-3 overflow-hidden"
                                 style="border:1.5px solid #e2e8f0;">

                                {{-- Info de la venta --}}
                                <div class="px-3 py-2 d-flex justify-content-between align-items-center"
                                     style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                                    <div>
                                        <div class="fw-bold text-dark small">
                                            <i class="bi bi-bicycle me-1 text-primary"></i>
                                            {{ $venta->motocicleta->marca }}
                                            {{ $venta->motocicleta->modelo }}
                                        </div>
                                        <div class="text-muted" style="font-size:0.75rem;">
                                            Precio original:
                                            ${{ number_format($venta->precio, 0, ',', '.') }}
                                            &middot;
                                            {{ \Carbon\Carbon::parse($venta->fecha ?? now())->format('d/m/Y') }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="text-muted" style="font-size:0.72rem;">Saldo pendiente</div>
                                        <div class="fw-bold text-danger" style="font-size:1rem;">
                                            ${{ number_format($venta->saldo, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>

                                {{-- Formulario de abono --}}
                                <form action="{{ route('abonos.store') }}" method="POST" class="px-3 py-3">
                                    @csrf
                                    <input type="hidden" name="venta_id" value="{{ $venta->id }}">
                                    <input type="hidden" name="tipo_abono" value="efectivo">
                                    <div class="d-flex gap-2 align-items-end">
                                        <div class="flex-fill">
                                            <label class="form-label mb-1"
                                                   style="font-size:0.8rem;font-weight:600;">
                                                Monto a abonar
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text fw-bold">$</span>
                                                <input type="text" name="monto"
                                                       class="form-control monto-abono"
                                                       placeholder="0"
                                                       data-max="{{ $venta->saldo }}"
                                                       required>
                                            </div>
                                        </div>
                                        <button type="submit"
                                                class="btn btn-success fw-semibold"
                                                style="white-space:nowrap;">
                                            <i class="bi bi-check-circle me-1"></i>Abonar
                                        </button>
                                    </div>
                                    <div class="mt-1">
                                        <span class="text-muted" style="font-size:0.75rem;">
                                            Máximo: ${{ number_format($venta->saldo, 0, ',', '.') }}
                                        </span>
                                        &nbsp;·&nbsp;
                                        <button type="button"
                                                class="btn btn-link btn-sm p-0 text-primary btn-pago-total"
                                                data-saldo="{{ $venta->saldo }}"
                                                style="font-size:0.75rem;text-decoration:none;">
                                            Pagar saldo completo
                                        </button>
                                    </div>
                                </form>

                            </div>
                        @endforeach
                    </div>

                </div>

            </div>
        </div>
    </div>
    @endif
@endforeach

@push('scripts')
<script>
// Formatear montos mientras se escribe
document.querySelectorAll('.monto-abono').forEach(input => {
    input.addEventListener('input', function () {
        let v = this.value.replace(/\./g, '').replace(/\D/g, '');
        this.value = v.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    });
});

// Botones "Pagar saldo completo"
document.querySelectorAll('.btn-pago-total').forEach(btn => {
    btn.addEventListener('click', function () {
        const saldo = this.dataset.saldo;
        const input = this.closest('form').querySelector('.monto-abono');
        const formatted = parseInt(saldo).toLocaleString('es-CO');
        input.value = formatted;
    });
});
</script>
@endpush

@endsection
