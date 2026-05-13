@extends('layouts.app')

@section('content')

@php $user = Auth::user(); @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title mb-0"><i class="bi bi-bicycle me-2 text-primary"></i>Motocicletas</h1>
        <p class="text-muted small mb-0 mt-1">
            {{ $motos->count() }} moto(s)
            @if($search) — búsqueda: <strong>"{{ $search }}"</strong> @endif
        </p>
    </div>
    @if($user->isAdmin())
        <a href="/motocicletas/create" class="btn btn-primary fw-semibold">
            <i class="bi bi-plus-circle me-1"></i>Nueva Moto
        </a>
    @endif
</div>

@if($user->isVendedor())
    <div class="readonly-notice">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Modo vendedor:</strong> puedes consultar el inventario disponible para registrar ventas.
    </div>
@endif
@if($user->isGerente())
    <div class="readonly-notice">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Modo gerente:</strong> acceso de consulta al inventario.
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
    <div class="col-sm-6 col-md-4">
        <div class="stat-card stat-blue">
            <i class="bi bi-bicycle stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Total Inventario</div>
                <div class="stat-value">{{ $totalMotos }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4">
        <div class="stat-card stat-green">
            <i class="bi bi-arrow-down-circle stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Entradas del Mes</div>
                <div class="stat-value">{{ $entradasMes }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4">
        <div class="stat-card stat-red">
            <i class="bi bi-arrow-up-circle stat-icon"></i>
            <div class="stat-body">
                <div class="stat-label">Salidas del Mes</div>
                <div class="stat-value">{{ $salidasMes }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Barra de búsqueda --}}
<div class="search-section">
    <form method="GET" action="/motocicletas" class="row g-2 align-items-end">
        <div class="col-md-6 col-lg-7">
            <label class="form-label mb-1"><i class="bi bi-search me-1 text-muted"></i>Buscar motocicleta</label>
            <input type="text" name="search" class="form-control"
                   placeholder="Marca, modelo o tipo..." value="{{ $search ?? '' }}">
        </div>
        <div class="col-md-3 col-lg-3">
            <label class="form-label mb-1"><i class="bi bi-funnel me-1 text-muted"></i>Estado</label>
            <select name="estado" class="form-select">
                <option value="">Todos los estados</option>
                <option value="1" {{ ($estado ?? '') === '1' ? 'selected' : '' }}>Disponible</option>
                <option value="0" {{ ($estado ?? '') === '0' ? 'selected' : '' }}>Vendida</option>
            </select>
        </div>
        <div class="col-md-3 col-lg-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill fw-semibold">
                <i class="bi bi-search me-1"></i>Buscar
            </button>
            @if($search || ($estado !== null && $estado !== ''))
                <a href="/motocicletas" class="btn btn-outline-secondary" title="Limpiar">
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
                <th>Imagen</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Año</th>
                <th>Tipo</th>
                <th>Precio</th>
                <th>Estado</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($motos as $moto)
                <tr>
                    <td>
                        @php $thumbnail = $moto->imagenes->first()?->imagen ?? $moto->imagen; @endphp
                        @if ($thumbnail)
                            <img src="/images/motos/{{ $thumbnail }}"
                                 style="height:52px;width:78px;object-fit:cover;border-radius:8px;
                                        box-shadow:0 2px 8px rgba(0,0,0,0.12);cursor:pointer;"
                                 title="Ver detalles"
                                 data-bs-toggle="modal"
                                 data-bs-target="#detalleModal{{ $moto->id }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light"
                                 style="height:52px;width:78px;border-radius:8px;
                                        color:#cbd5e1;border:1.5px dashed #e2e8f0;">
                                <i class="bi bi-bicycle fs-4"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-bold text-dark">{{ $moto->marca }}</td>
                    <td>{{ $moto->modelo }}</td>
                    <td class="text-muted">{{ $moto->anio }}</td>
                    <td>
                        <span class="badge bg-secondary bg-opacity-15 text
                                     border border-secondary border-opacity-25">
                            {{ $moto->tipo }}
                        </span>
                    </td>
                    <td class="fw-bold text-success">
                        ${{ number_format($moto->precio, 0, ',', '.') }}
                    </td>
                    <td>
                        @if ($moto->disponible)
                            <span class="badge" style="background:#dcfce7;color:#166534;padding:0.4em 0.8em;">
                                <i class="bi bi-check-circle me-1"></i>Disponible
                            </span>
                        @else
                            <span class="badge" style="background:#fee2e2;color:#991b1b;padding:0.4em 0.8em;">
                                <i class="bi bi-x-circle me-1"></i>Vendida
                            </span>
                        @endif
                    </td>
                    <td class="text-center" style="white-space:nowrap;">

                        {{-- Ver detalles: todos los roles --}}
                        <button class="btn btn-sm btn-outline-primary me-1"
                                title="Ver detalles"
                                data-bs-toggle="modal"
                                data-bs-target="#detalleModal{{ $moto->id }}">
                            <i class="bi bi-eye"></i>
                        </button>

                        @if($user->isAdmin())
                            <a href="/motocicletas/{{ $moto->id }}/edit"
                               class="btn btn-warning btn-sm me-1" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="/motocicletas/{{ $moto->id }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar la moto {{ addslashes($moto->marca) }} {{ addslashes($moto->modelo) }}?')">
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
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-bicycle"></i>
                            @if($search || ($estado !== null && $estado !== ''))
                                <p>No se encontraron motos con los filtros aplicados.</p>
                                <a href="/motocicletas" class="btn btn-sm btn-outline-secondary mt-1">Ver todas</a>
                            @else
                                <p>No hay motocicletas registradas aún.</p>
                                @if($user->isAdmin())
                                    <a href="/motocicletas/create" class="btn btn-sm btn-primary mt-1">
                                        <i class="bi bi-plus-circle me-1"></i>Agregar primera moto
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

{{-- ── MODALES DE DETALLE ──────────────────────────────────────────── --}}
@foreach ($motos as $moto)
<div class="modal fade" id="detalleModal{{ $moto->id }}" tabindex="-1"
     aria-labelledby="detalleLabel{{ $moto->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius:18px;overflow:hidden;">

            {{-- Cabecera --}}
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="detalleLabel{{ $moto->id }}">
                        {{ $moto->marca }} {{ $moto->modelo }}
                    </h5>
                    <p class="text-muted small mb-0">{{ $moto->anio }} · {{ $moto->tipo }}</p>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>

            {{-- Cuerpo --}}
            <div class="modal-body px-4 pt-3 pb-4">
                <div class="row g-4">

                    {{-- Galería --}}
                    <div class="col-md-5">
                        @php
                            $fotos = collect();
                            if ($moto->imagen) $fotos->push($moto->imagen);
                            foreach ($moto->imagenes as $img) $fotos->push($img->imagen);
                        @endphp

                        @if ($fotos->isEmpty())
                            <div class="d-flex flex-column align-items-center justify-content-center
                                        bg-light text-muted w-100"
                                 style="height:220px;border-radius:12px;
                                        border:2px dashed #e2e8f0;gap:0.5rem;">
                                <i class="bi bi-bicycle" style="font-size:3.5rem;opacity:0.3;"></i>
                                <span class="small">Sin fotos</span>
                            </div>

                        @elseif ($fotos->count() === 1)
                            <img src="/images/motos/{{ $fotos->first() }}"
                                 alt="{{ $moto->marca }} {{ $moto->modelo }}"
                                 class="w-100"
                                 style="border-radius:12px;object-fit:cover;
                                        max-height:280px;box-shadow:0 8px 30px rgba(0,0,0,0.15);">

                        @else
                            <div id="carousel{{ $moto->id }}" class="carousel slide" data-bs-ride="false"
                                 style="border-radius:12px;overflow:hidden;box-shadow:0 8px 30px rgba(0,0,0,0.15);">
                                <div class="carousel-indicators">
                                    @foreach ($fotos as $i => $foto)
                                        <button type="button"
                                                data-bs-target="#carousel{{ $moto->id }}"
                                                data-bs-slide-to="{{ $i }}"
                                                @if($i === 0) class="active" aria-current="true" @endif
                                                aria-label="Foto {{ $i + 1 }}"></button>
                                    @endforeach
                                </div>
                                <div class="carousel-inner">
                                    @foreach ($fotos as $i => $foto)
                                        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                                            <img src="/images/motos/{{ $foto }}"
                                                 class="d-block w-100"
                                                 alt="Foto {{ $i + 1 }}"
                                                 style="object-fit:cover;height:260px;">
                                        </div>
                                    @endforeach
                                </div>
                                <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carousel{{ $moto->id }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"
                                          style="background-color:rgba(0,0,0,0.3);border-radius:50%;padding:8px;"></span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                        data-bs-target="#carousel{{ $moto->id }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"
                                          style="background-color:rgba(0,0,0,0.3);border-radius:50%;padding:8px;"></span>
                                </button>
                            </div>
                            <p class="text-muted small text-center mt-1 mb-0">
                                <i class="bi bi-images me-1"></i>{{ $fotos->count() }} fotos
                            </p>
                        @endif

                        {{-- Badge de disponibilidad --}}
                        <div class="mt-2 text-center">
                            @if ($moto->disponible)
                                <span class="badge px-3 py-2 fs-6"
                                      style="background:#dcfce7;color:#166534;">
                                    <i class="bi bi-check-circle-fill me-1"></i>Disponible
                                </span>
                            @else
                                <span class="badge px-3 py-2 fs-6"
                                      style="background:#fee2e2;color:#991b1b;">
                                    <i class="bi bi-x-circle-fill me-1"></i>Vendida
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Tabla de especificaciones --}}
                    <div class="col-md-7">
                        <h6 class="fw-bold text-muted text-uppercase mb-3"
                            style="font-size:0.72rem;letter-spacing:0.08em;">
                            <i class="bi bi-list-ul me-1"></i>Especificaciones
                        </h6>
                        <table class="table table-borderless mb-0" style="font-size:0.9rem;">
                            <tbody>
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td class="text-muted fw-semibold ps-0" style="width:40%;">
                                        <i class="bi bi-tag me-2 text-primary opacity-75"></i>Marca
                                    </td>
                                    <td class="fw-bold text-dark pe-0">{{ $moto->marca }}</td>
                                </tr>
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td class="text-muted fw-semibold ps-0">
                                        <i class="bi bi-bicycle me-2 text-primary opacity-75"></i>Modelo
                                    </td>
                                    <td class="fw-bold text-dark pe-0">{{ $moto->modelo }}</td>
                                </tr>
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td class="text-muted fw-semibold ps-0">
                                        <i class="bi bi-calendar3 me-2 text-primary opacity-75"></i>Año
                                    </td>
                                    <td class="fw-bold text-dark pe-0">{{ $moto->anio }}</td>
                                </tr>
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td class="text-muted fw-semibold ps-0">
                                        <i class="bi bi-grid me-2 text-primary opacity-75"></i>Tipo
                                    </td>
                                    <td class="pe-0">
                                        <span class="badge bg-secondary bg-opacity-15 text
                                                     border border-secondary border-opacity-25">
                                            {{ $moto->tipo }}
                                        </span>
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td class="text-muted fw-semibold ps-0">
                                        <i class="bi bi-star me-2 text-primary opacity-75"></i>Condición
                                    </td>
                                    <td class="pe-0">
                                        @if(isset($moto->estado))
                                            <span class="text-capitalize fw-semibold">{{ $moto->estado }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td class="text-muted fw-semibold ps-0">
                                        <i class="bi bi-cash-stack me-2 text-success opacity-75"></i>Precio
                                    </td>
                                    <td class="pe-0">
                                        <span class="fw-bold text-success fs-5">
                                            ${{ number_format($moto->precio, 0, ',', '.') }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-semibold ps-0">
                                        <i class="bi bi-clock me-2 text-primary opacity-75"></i>Registrada
                                    </td>
                                    <td class="text-muted small pe-0">
                                        {{ $moto->created_at ? $moto->created_at->format('d/m/Y') : '—' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        {{-- Botones de acción dentro del modal --}}
                        @if($user->isAdmin())
                            <div class="mt-4 pt-3 border-top d-flex gap-2">
                                <a href="/motocicletas/{{ $moto->id }}/edit"
                                   class="btn btn-warning fw-semibold flex-fill">
                                    <i class="bi bi-pencil me-1"></i>Editar
                                </a>
                                <form action="/motocicletas/{{ $moto->id }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar esta moto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger fw-semibold" title="Eliminar">
                                        <i class="bi bi-trash me-1"></i>Eliminar
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endforeach

@endsection
