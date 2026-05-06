@extends('layouts.base')
@section('header')
@endsection

@section('content')
<main class="tareas-main">
    @include('layouts.components.alert')

    {{-- Hero con botón integrado --}}
    <div class="productos-hero">
        <div class="productos-hero__text">
            <h2 class="productos-hero__title">Mis Tareas</h2>
            <p class="productos-hero__sub">Gestiona y organiza tus actividades</p>
        </div>
        <a href="{{ route('tarea.create') }}" class="btn-agregar">
            <i class="bi bi-plus-lg"></i> Agregar Tarea
        </a>
    </div>

    {{-- Tabla --}}
    <div class="tareas-table-wrap">
        @if($tareas->isEmpty())
            <div class="productos-empty">
                <i class="bi bi-clipboard-x productos-empty__icon"></i>
                <h5 class="productos-empty__title">No hay tareas aún</h5>
                <p class="productos-empty__sub">Comienza agregando tu primera tarea</p>
                <a href="{{ route('tarea.create') }}" class="btn-agregar mt-3">
                    <i class="bi bi-plus-lg"></i> Agregar Tarea
                </a>
            </div>
        @else
            <table class="tareas-table">
                <thead>
                    <tr>
                        <th class="tareas-th tareas-th--num">#</th>
                        <th class="tareas-th">Título</th>
                        <th class="tareas-th tareas-th--desc">Descripción</th>
                        <th class="tareas-th">Fecha</th>
                        <th class="tareas-th">Estado</th>
                        <th class="tareas-th tareas-th--center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tareas as $tarea)
                        <tr class="tareas-row {{ $tarea->atendido ? 'tareas-row--done' : '' }}">
                            <td class="tareas-td tareas-td--num">{{ $loop->iteration }}</td>
                            <td class="tareas-td tareas-td--title">{{ $tarea->titulo }}</td>
                            <td class="tareas-td tareas-td--desc">{{ $tarea->descripcion }}</td>
                            <td class="tareas-td tareas-td--fecha">
                                <i class="bi bi-calendar3 me-1" style="color:#90a4ae;"></i>
                                {{ \Carbon\Carbon::parse($tarea->fecha)->format('d M Y') }}
                            </td>
                            <td class="tareas-td">
                                @if($tarea->atendido)
                                    <span class="tarea-badge tarea-badge--done">
                                        <i class="bi bi-check-lg"></i> Completada
                                    </span>
                                @else
                                    <span class="tarea-badge tarea-badge--pending">
                                        <i class="bi bi-clock"></i> Pendiente
                                    </span>
                                @endif
                            </td>
                            <td class="tareas-td tareas-td--actions">
                                <div class="tareas-actions">
                                    <a href="{{ route('tarea.edit', $tarea->id) }}"
                                       class="tarea-btn tarea-btn--edit" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('tarea.destroy', $tarea->id) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar esta tarea?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="tarea-btn tarea-btn--delete" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</main>
@endsection
@section('footer')
@endsection