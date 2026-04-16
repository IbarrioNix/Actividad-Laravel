@extends('layouts.base')

@section('header')

@endsection

@section('content')
    <!-- MAIN -->
    <main class="grow d-flex align-items-center py-5">
        <div class="container">
            <div class="row align-items-center g-5">

                <!-- IZQUIERDA: Texto -->
                <div class="col-md-6 text-center text-md-start">
                    <h2 class="fw-bold text-primary mb-3">Proyecto de Laravel</h2>
                    <p class="text-secondary mb-3">Bienvenido a mi primer proyecto</p>
                    <p class="fs-4 fw-semibold text-primary">
                        ¡Primer proyecto de Laravel, qué emoción! 
                        <span class="text-info">wiiiii 🎉</span>
                    </p>
                    <p class="text-secondary">
                        Aquí estoy aprendiendo a usar lo basico del laravel. 
                        ¡Apenas empieza el camino!
                    </p>
                </div>

                <!-- DERECHA: Card -->
                <div class="col-md-6 d-flex justify-content-center">
                    <div class="card border-0 rounded-4 shadow card-custom">
                        <img src="{{ asset('assets/images/royer.jpeg') }}" alt="Escritorio" class="card-img-top rounded-top-4 card-img-custom">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-primary mb-1">Mario Alberto Ibarra Perez.</h5>
                            <p class="card-text text-secondary small mb-3">Desarrollador web en formación usando Laravel y PHP.</p>
                            <a href="#" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">Ver perfil</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
@endsection

@section('footer')
@endsection
