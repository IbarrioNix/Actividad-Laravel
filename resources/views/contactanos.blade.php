@extends('layouts.base')

@section('header')

@endsection

@section('content')

    <!-- MAIN -->
    <main class="flex-grow-1 d-flex flex-column align-items-center justify-content-center py-5">
        <div class="card border-0 rounded-4 shadow p-4" style="width: 100%; max-width: 480px;">

            <h2 class="fw-bold text-primary text-center mb-1">Contáctanos</h2>
            <p class="text-secondary text-center small mb-4">Déjanos tus datos y te respondemos pronto</p>

            <!-- FORMULARIO -->
            <form>
                {{-- Correo --}}
                <div class="mb-3">
                    <label for="correo" class="form-label fw-semibold text-primary">Correo electrónico</label>
                    <input 
                        type="email" 
                        class="form-control rounded-3" 
                        id="correo" 
                        placeholder="ejemplo@correo.com"
                    >
                </div>

                {{-- Teléfono --}}
                <div class="mb-4">
                    <label for="telefono" class="form-label fw-semibold text-primary">Teléfono</label>
                    <input 
                        type="tel" 
                        class="form-control rounded-3" 
                        id="telefono" 
                        placeholder="+52 81 0000 0000"
                    >
                </div>

                {{-- Botón --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary rounded-pill fw-semibold py-2">
                        Enviar →
                    </button>
                </div>
            </form>

        </div>
    </main>

@endsection

@section('footer')
@endsection
