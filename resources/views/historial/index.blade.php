@extends('layouts.app')

@section('content')

{{-- Encabezado --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Historial de Pagos</h1>
        <p class="text-muted small mb-0 mt-1">Registro de todos los abonos realizados</p>
    </div>
    @if($abonos->count() > 0)
        <div class="text-end">
            <div class="text-muted small">Total filtrado</div>
            <div class="fw-bold text-success fs-5">
                ${{ number_format($totalAbonos, 0, ',', '.') }}
            </div>
        </div>
    @endif
</div>

@if (session('success'))
    <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

{{-- Filtros --}}
<div class="search-section mb-4">
    <form method="GET" action="/historial" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">
                <i class="bi bi-person me-1 text-muted"></i>Buscar cliente
            </label>
            <input type="text" name="cliente" class="form-control"
                   placeholder="Nombre del cliente..." value="{{ request('cliente') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">
                <i class="bi bi-calendar me-1 text-muted"></i>Desde
            </label>
            <input type="date" name="fecha_inicio" class="form-control"
                   value="{{ request('fecha_inicio') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">
                <i class="bi bi-calendar-check me-1 text-muted"></i>Hasta
            </label>
            <input type="date" name="fecha_fin" class="form-control"
                   value="{{ request('fecha_fin') }}">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill fw-semibold">
                <i class="bi bi-search me-1"></i>Filtrar
            </button>
            @if(request('cliente') || request('fecha_inicio') || request('fecha_fin'))
                <a href="/historial" class="btn btn-outline-secondary" title="Limpiar filtros">
                    <i class="bi bi-x-circle"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabla --}}
@if ($abonos->count() > 0)
    <div class="table-card">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Motocicleta</th>
                    <th>Monto Abono</th>
                    <th>Saldo Restante</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($abonos as $abono)
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark border" style="font-size:0.78rem;font-weight:600;">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ \Carbon\Carbon::parse($abono->fecha)->format('d/m/Y') }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                                     style="width:30px;height:30px;font-size:0.78rem;font-weight:700;flex-shrink:0;">
                                    {{ strtoupper(substr($abono->venta->cliente->nombre, 0, 1)) }}
                                </div>
                                <span class="fw-semibold small">{{ $abono->venta->cliente->nombre }}</span>
                            </div>
                        </td>
                        <td class="small">
                            <span class="fw-semibold">{{ $abono->venta->motocicleta->marca }}</span>
                            <span class="text-muted">{{ $abono->venta->motocicleta->modelo }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-success">${{ number_format($abono->monto, 0, ',', '.') }}</div>
                            @if(($abono->tipo ?? 'efectivo') === 'moto')
                                <span class="badge mt-1" style="background:#eff6ff;color:#1d4ed8;font-size:0.72rem;">
                                    <i class="bi bi-bicycle me-1"></i>En moto
                                </span>
                                @if($abono->motocicleta)
                                    <div class="text-muted" style="font-size:0.72rem;">
                                        {{ $abono->motocicleta->marca }} {{ $abono->motocicleta->modelo }}
                                        ({{ $abono->motocicleta->anio }})
                                    </div>
                                @endif
                            @else
                                <span class="badge mt-1" style="background:#f0fdf4;color:#166534;font-size:0.72rem;">
                                    <i class="bi bi-cash me-1"></i>Efectivo
                                </span>
                            @endif
                        </td>
                        <td>
                            @if ($abono->venta->saldo > 0)
                                <span class="text-danger fw-bold small">
                                    ${{ number_format($abono->venta->saldo, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="badge" style="background:#dcfce7;color:#166534;padding:0.35em 0.75em;">
                                    <i class="bi bi-check-circle me-1"></i>Pagado
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background:#1e293b;color:white;">
                    <td colspan="3" class="text-end fw-bold py-3 px-3" style="font-size:0.85rem;text-transform:uppercase;letter-spacing:0.05em;">
                        Total filtrado:
                    </td>
                    <td class="fw-bold py-3" style="color:#4ade80;font-size:1rem;">
                        ${{ number_format($totalAbonos, 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <p class="text-muted small mt-2 ms-1">
        <i class="bi bi-info-circle me-1"></i>{{ $abonos->count() }} registro(s) encontrado(s)
    </p>
@else
    <div class="card">
        <div class="empty-state py-5">
            <i class="bi bi-inbox"></i>
            <p class="text-muted">No se encontraron pagos con los filtros aplicados.</p>
            @if(request('cliente') || request('fecha_inicio') || request('fecha_fin'))
                <a href="/historial" class="btn btn-sm btn-outline-secondary mt-2">
                    <i class="bi bi-x-circle me-1"></i>Limpiar filtros
                </a>
            @endif
        </div>
    </div>
@endif

@endsection
