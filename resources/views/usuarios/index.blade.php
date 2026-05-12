@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title mb-0"><i class="bi bi-people-fill me-2 text-primary"></i>Gestión de Usuarios</h1>
        <p class="text-muted small mb-0 mt-1">{{ $usuarios->count() }} usuario(s) registrado(s)</p>
    </div>
    <a href="/usuarios/create" class="btn btn-primary fw-semibold">
        <i class="bi bi-person-plus me-1"></i>Nuevo Usuario
    </a>
</div>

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

<div class="table-card">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>Usuario</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Registrado</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($usuarios as $usuario)
                @php
                    $badgeClass = match($usuario->role) {
                        'admin'    => 'badge-role-admin',
                        'vendedor' => 'badge-role-vendedor',
                        'gerente'  => 'badge-role-gerente',
                        default    => 'bg-secondary',
                    };
                    $icon = match($usuario->role) {
                        'admin'    => 'bi-shield-fill-check',
                        'vendedor' => 'bi-cart-fill',
                        'gerente'  => 'bi-graph-up-arrow',
                        default    => 'bi-person',
                    };
                @endphp
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:36px;height:36px;font-size:0.88rem;font-weight:700;flex-shrink:0;">
                                {{ strtoupper(substr($usuario->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold text-dark">
                                    {{ $usuario->name }}
                                    @if($usuario->id === Auth::id())
                                        <span class="text-muted small">(tú)</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="text-muted small">{{ $usuario->email }}</td>
                    <td>
                        <span class="role-badge {{ $badgeClass }}">
                            <i class="bi {{ $icon }} me-1"></i>{{ $usuario->role_label }}
                        </span>
                    </td>
                    <td class="text-muted small">
                        {{ $usuario->created_at ? $usuario->created_at->format('d/m/Y') : '—' }}
                    </td>
                    <td class="text-center">
                        <a href="/usuarios/{{ $usuario->id }}/edit"
                           class="btn btn-warning btn-sm me-1" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @if($usuario->id !== Auth::id())
                            <form action="/usuarios/{{ $usuario->id }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar al usuario {{ addslashes($usuario->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary btn-sm" disabled title="No puedes eliminarte a ti mismo">
                                <i class="bi bi-trash"></i>
                            </button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <p>No hay usuarios registrados.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Leyenda de roles --}}
<div class="card mt-4">
    <div class="card-body py-3">
        <p class="text-muted small fw-semibold mb-2">
            <i class="bi bi-info-circle me-1"></i>Permisos por rol:
        </p>
        <div class="row g-2">
            <div class="col-md-4">
                <div class="p-3 rounded-3" style="background:#fef3c7;border:1px solid #fde68a;">
                    <div class="fw-bold small mb-1">
                        <i class="bi bi-shield-fill-check me-1" style="color:#92400e;"></i>
                        <span style="color:#92400e;">Administrador</span>
                    </div>
                    <div class="text-muted" style="font-size:0.78rem;line-height:1.6;">
                        ✅ Gestión completa de inventario (RF-1 a RF-4)<br>
                        ✅ Ventas, clientes y abonos<br>
                        ✅ Reportes y métricas<br>
                        ✅ Gestión de usuarios del sistema
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3" style="background:#dbeafe;border:1px solid #bfdbfe;">
                    <div class="fw-bold small mb-1">
                        <i class="bi bi-cart-fill me-1" style="color:#1e40af;"></i>
                        <span style="color:#1e40af;">Vendedor</span>
                    </div>
                    <div class="text-muted" style="font-size:0.78rem;line-height:1.6;">
                        👁️ Solo visualiza el inventario<br>
                        ✅ Registrar y gestionar clientes (RF-8)<br>
                        ✅ Registrar ventas (RF-5, RF-9, RF-10)<br>
                        ✅ Registrar abonos y deudas (RF-11, RF-13)
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3" style="background:#dcfce7;border:1px solid #bbf7d0;">
                    <div class="fw-bold small mb-1">
                        <i class="bi bi-graph-up-arrow me-1" style="color:#166534;"></i>
                        <span style="color:#166534;">Gerente</span>
                    </div>
                    <div class="text-muted" style="font-size:0.78rem;line-height:1.6;">
                        👁️ Lectura de inventario, clientes y ventas<br>
                        ✅ Control de ventas mensuales (RF-6)<br>
                        ✅ Generar reportes detallados (RF-7)<br>
                        ✅ Consultar historial de pagos (RF-14)
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
