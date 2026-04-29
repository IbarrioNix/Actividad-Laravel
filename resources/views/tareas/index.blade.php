@extends('layouts.base')

@section('header')
@endsection

@section('content')

    <!-- MAIN -->
    <main class="grow py-5 px-4">
         @include('layouts.components.alert')
        <h2 class="fw-bold text-primary text-center mb-1">Mis Tareas</h2>
        <p class="text-secondary text-center mb-4">Gestiona y organiza tus actividades</p>

        <!-- BOTÓN ALINEADO A LA DERECHA -->
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('tarea.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i> Agregar Tarea
            </a>
        </div>

        <!-- TABLA DE TAREAS -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tareas as $tarea)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $tarea->titulo }}</td>
                            <td>{{ $tarea->descripcion }}</td>
                            <td>{{ $tarea->fecha }}</td>
                            <td>
                                @if($tarea->atendido)
                                    <span class="badge bg-success">Completada</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <!-- Editar -->
                                    <a href="{{ route('tarea.edit', $tarea->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <!-- Eliminar -->
                                    <form action="{{ route('tarea.destroy', $tarea->id) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar esta tarea?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

@endsection

@section('footer')
@endsection