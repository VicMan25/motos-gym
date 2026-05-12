@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title mb-0"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Reportes de Ventas</h1>
        <p class="text-muted small mb-0 mt-1">RF-6 Control mensual · RF-7 Reportes detallados</p>
    </div>
</div>

{{-- Filtro de periodo --}}
<div class="search-section mb-4">
    <form method="GET" action="/reportes" class="row g-2 align-items-end">
        <div class="col-md-4 col-lg-3">
            <label class="form-label"><i class="bi bi-calendar me-1 text-muted"></i>Fecha inicio</label>
            <input type="date" name="fecha_inicio" class="form-control" value="{{ $fechaInicio }}">
        </div>
        <div class="col-md-4 col-lg-3">
            <label class="form-label"><i class="bi bi-calendar-check me-1 text-muted"></i>Fecha fin</label>
            <input type="date" name="fecha_fin" class="form-control" value="{{ $fechaFin }}">
        </div>
        <div class="col-md-4 col-lg-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary fw-semibold flex-fill">
                <i class="bi bi-search me-1"></i>Generar Reporte
            </button>
            <a href="/reportes" class="btn btn-outline-secondary" title="Mes actual">
                <i class="bi bi-arrow-clockwise"></i>
            </a>
        </div>
        <div class="col-lg-3 d-none d-lg-flex align-items-end">
            <p class="text-muted small mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }}
                → {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
            </p>
        </div>
    </form>
</div>

{{-- Tarjetas resumen (RF-6) --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-4 col-lg-2">
        <div class="stat-card stat-blue">
            <i class="bi bi-receipt stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Total Ventas</div>
                <div class="stat-value">{{ $totalVentas }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4 col-lg-2">
        <div class="stat-card stat-green">
            <i class="bi bi-cash stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Ingreso Total</div>
                <div class="stat-value" style="font-size:1.2rem">${{ number_format($totalIngreso, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4 col-lg-2">
        <div class="stat-card stat-teal">
            <i class="bi bi-wallet stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Contado</div>
                <div class="stat-value" style="font-size:1.2rem">${{ number_format($ingresoContado, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4 col-lg-2">
        <div class="stat-card stat-amber">
            <i class="bi bi-credit-card stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Crédito</div>
                <div class="stat-value" style="font-size:1.2rem">${{ number_format($ingresoCredito, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4 col-lg-2">
        <div class="stat-card stat-red">
            <i class="bi bi-exclamation-triangle stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Saldo Pendiente</div>
                <div class="stat-value" style="font-size:1.1rem">${{ number_format($saldoPendiente, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4 col-lg-2">
        <div class="stat-card stat-violet">
            <i class="bi bi-cash-stack stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Abonos Período</div>
                <div class="stat-value" style="font-size:1.1rem">${{ number_format($abonosEnPeriodo, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Desglose por tipo --}}
<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark mb-3">
                    <i class="bi bi-pie-chart me-2 text-primary"></i>Distribución por tipo de pago
                </h6>
                @if($totalVentas > 0)
                    @php
                        $contadoCount = $ventas->where('tipo_pago', 'contado')->count();
                        $creditoCount = $ventas->where('tipo_pago', 'credito')->count();
                        $pctContado   = round(($contadoCount / $totalVentas) * 100);
                        $pctCredito   = 100 - $pctContado;
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small fw-semibold text-primary">Contado</span>
                            <span class="small text-muted">{{ $contadoCount }} ventas ({{ $pctContado }}%)</span>
                        </div>
                        <div class="progress" style="height:8px;border-radius:4px;">
                            <div class="progress-bar bg-primary" style="width:{{ $pctContado }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small fw-semibold text-warning">Crédito</span>
                            <span class="small text-muted">{{ $creditoCount }} ventas ({{ $pctCredito }}%)</span>
                        </div>
                        <div class="progress" style="height:8px;border-radius:4px;">
                            <div class="progress-bar bg-warning" style="width:{{ $pctCredito }}%"></div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-top">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="fw-bold text-success">${{ number_format($ingresoContado, 0, ',', '.') }}</div>
                                <div class="text-muted" style="font-size:0.75rem;">Ingreso contado</div>
                            </div>
                            <div class="col-6">
                                <div class="fw-bold text-warning">${{ number_format($ingresoCredito, 0, ',', '.') }}</div>
                                <div class="text-muted" style="font-size:0.75rem;">Ingreso crédito</div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="empty-state py-3">
                        <i class="bi bi-pie-chart" style="font-size:2rem;"></i>
                        <p class="small">Sin datos para el período.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark mb-3">
                    <i class="bi bi-calendar3 me-2 text-success"></i>Ventas por día en el período
                </h6>
                @if($ventasPorDia->count() > 0)
                    <div class="d-flex flex-column gap-2" style="max-height:220px;overflow-y:auto;">
                        @foreach($ventasPorDia->sortKeys() as $dia => $cantidad)
                            @php $maxDia = $ventasPorDia->max(); @endphp
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted small" style="min-width:75px;">{{ $dia }}</span>
                                <div class="flex-fill bg-light rounded" style="height:20px;position:relative;">
                                    <div class="bg-primary rounded" style="height:100%;width:{{ ($cantidad / $maxDia) * 100 }}%;opacity:0.7;"></div>
                                </div>
                                <span class="fw-bold small text-primary" style="min-width:20px;">{{ $cantidad }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state py-3">
                        <i class="bi bi-bar-chart" style="font-size:2rem;"></i>
                        <p class="small">Sin ventas en el período.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Tabla detallada (RF-7) --}}
<div class="table-card">
    <div class="px-3 py-3 border-bottom" style="background:#f8fafc;">
        <span class="fw-bold text-dark">
            <i class="bi bi-list-ul me-2"></i>Detalle de ventas
        </span>
        <span class="text-muted small ms-2">{{ $ventas->count() }} registro(s)</span>
    </div>
    @if($ventas->count() > 0)
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Motocicleta</th>
                    <th>Tipo Pago</th>
                    <th>Precio</th>
                    <th>Saldo</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ventas as $venta)
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark border" style="font-size:0.78rem;">
                                {{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y') }}
                            </span>
                        </td>
                        <td class="fw-semibold small">{{ $venta->cliente->nombre }}</td>
                        <td class="small">
                            <span class="fw-semibold">{{ $venta->motocicleta->marca }}</span>
                            {{ $venta->motocicleta->modelo }}
                        </td>
                        <td>
                            @if($venta->tipo_pago === 'contado')
                                <span class="badge" style="background:#dbeafe;color:#1e40af;">Contado</span>
                            @else
                                <span class="badge" style="background:#fef3c7;color:#92400e;">Crédito</span>
                            @endif
                        </td>
                        <td class="fw-bold text-success">
                            ${{ number_format($venta->precio, 0, ',', '.') }}
                        </td>
                        <td>
                            @if($venta->saldo > 0)
                                <span class="text-danger fw-semibold small">
                                    ${{ number_format($venta->saldo, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="badge" style="background:#dcfce7;color:#166534;">Pagado</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background:#1e293b;color:white;">
                    <td colspan="4" class="text-end fw-bold py-3 px-3" style="font-size:0.82rem;text-transform:uppercase;">Total período:</td>
                    <td class="fw-bold py-3" style="color:#4ade80;font-size:0.95rem;">${{ number_format($totalIngreso, 0, ',', '.') }}</td>
                    <td class="py-3" style="color:#f87171;font-size:0.85rem;">${{ number_format($saldoPendiente, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @else
        <div class="empty-state">
            <i class="bi bi-bar-chart"></i>
            <p>No hay ventas en el período seleccionado.</p>
        </div>
    @endif
</div>

@endsection
