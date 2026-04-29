@extends('layouts.base')

@section('header')
@endsection

@section('content')
 
    <main class="grow py-5 px-4 d-flex justify-content-center">
        @include('layouts.components.alert')

        <div class="w-100" style="max-width: 500px;">
            
            <h2 class="fw-bold text-primary text-center mb-1">Mis Tareas - Crear</h2>
            <p class="text-secondary text-center mb-5">Pestana para anadir tareas</p>

            <form action="{{ route('tarea.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="txtTitulo" class="form-label">Titulo</label>
                    <input type="text" class="form-control" id="txtTitulo" name="titulo" placeholder="Titulo">
                </div>

                <div class="mb-3">
                    <label for="txtDesc" class="form-label">Descripcion</label>
                    <input type="text" class="form-control" id="txtDesc" name="descripcion" placeholder="Descripcion">
                </div>
                
                <div class="mb-3">
                    <label for="txtDate" class="form-label">Fecha</label>
                    <input type="date" class="form-control" id="txtDate" name="fecha">
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" id="switchCheckDefault" name="atendido">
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