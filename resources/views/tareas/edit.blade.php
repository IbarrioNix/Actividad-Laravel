@extends('layouts.base')

@section('header')
@endsection

@section('content')

    <main class="grow py-5 px-4 d-flex justify-content-center">
        @include('layouts.components.alert')

        <div class="w-100" style="max-width: 500px;">

            <h2 class="fw-bold text-primary text-center mb-1">Mis Tareas - Editar</h2>
            <p class="text-secondary text-center mb-5">Modifica los datos de la tarea</p>

            <form action="{{ route('tarea.update', $tarea->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="txtTitulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="txtTitulo" name="titulo"
                           value="{{ $tarea->titulo }}" placeholder="Título">
                </div>

                <div class="mb-3">
                    <label for="txtDesc" class="form-label">Descripción</label>
                    <input type="text" class="form-control" id="txtDesc" name="descripcion"
                           value="{{ $tarea->descripcion }}" placeholder="Descripción">
                </div>

                <div class="mb-3">
                    <label for="txtDate" class="form-label">Fecha</label>
                    <input type="date" class="form-control" id="txtDate" name="fecha"
                           value="{{ $tarea->fecha }}">
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch"
                           id="switchCheckDefault" name="atendido"
                           {{ $tarea->atendido ? 'checked' : '' }}>
                    <label class="form-check-label" for="switchCheckDefault">Atendido</label>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('tarea.index') }}" class="btn btn-outline-secondary w-50">Cancelar</a>
                    <button type="submit" class="btn btn-primary w-50">Guardar cambios</button>
                </div>

            </form>

        </div>

    </main>

@endsection

@section('footer')
@endsection