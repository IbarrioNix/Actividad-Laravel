@extends('layouts.base')
@section('header')
@endsection

@section('content')
<main class="edit-main">
    @include('layouts.components.alert')

    <div class="edit-card">
        <div class="edit-card__icon">
            <i class="bi bi-pencil-square"></i>
        </div>
        <h2 class="edit-card__title">Editar Tarea</h2>
        <p class="edit-card__sub">Modifica los datos de la tarea</p>

        <form action="{{ route('tarea.update', $tarea->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="edit-field">
                <label for="txtTitulo" class="edit-label">Título</label>
                <div class="edit-input-wrap">
                    <i class="bi bi-check2-square edit-input-icon"></i>
                    <input type="text" class="edit-input" id="txtTitulo"
                           name="titulo" value="{{ $tarea->titulo }}"
                           placeholder="Título de la tarea">
                </div>
            </div>

            <div class="edit-field">
                <label for="txtDesc" class="edit-label">Descripción</label>
                <div class="edit-input-wrap">
                    <i class="bi bi-card-text edit-input-icon"></i>
                    <input type="text" class="edit-input" id="txtDesc"
                           name="descripcion" value="{{ $tarea->descripcion }}"
                           placeholder="Descripción de la tarea">
                </div>
            </div>

            <div class="edit-field">
                <label for="txtDate" class="edit-label">Fecha</label>
                <div class="edit-input-wrap">
                    <i class="bi bi-calendar3 edit-input-icon"></i>
                    <input type="date" class="edit-input" id="txtDate"
                           name="fecha" value="{{ $tarea->fecha }}">
                </div>
            </div>

            <div class="tarea-switch-wrap">
                <label class="tarea-switch-label" for="switchCheckDefault">
                    <i class="bi bi-check-circle"></i> Atendido
                </label>
                <label class="tarea-switch">
                    <input type="checkbox" role="switch"
                           id="switchCheckDefault" name="atendido"
                           {{ $tarea->atendido ? 'checked' : '' }}>
                    <span class="tarea-switch__slider"></span>
                </label>
            </div>

            <div class="edit-actions">
                <a href="{{ route('tarea.index') }}" class="btn-edit-cancel">
                    <i class="bi bi-arrow-left"></i> Cancelar
                </a>
                <button type="submit" class="btn-edit-save">
                    <i class="bi bi-check-lg"></i> Guardar cambios
                </button>
            </div>
        </form>
    </div>
</main>
@endsection
@section('footer')
@endsection