@extends('layouts.app')

@section('title', 'Home - Bavaria CD Popayán')

@section('content')

<!-- ================= HERO ================= -->
<section class="hero-section">

    <!-- VIDEO -->
    <video autoplay muted loop playsinline class="hero-video">
        <source src="{{ asset('videos/cervesa-bg.mp4') }}" type="video/mp4">
    </video>

    <!-- OVERLAY -->
    <div class="hero-overlay"></div>

    <!-- CONTENIDO -->
    <div class="hero-content text-center text-white">
        <h1 class="display-3 fw-bold mb-4">
            Nuestro Equipo <br>
            <span class="text-warning">Nuestra Pasión</span>
        </h1>

        <p class="lead fs-4 mb-4">
            Centro de Distribución Bavaria Popayán
        </p>

        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="{{ route('publicaciones') }}" class="btn btn-danger btn-lg px-5 py-3">
                📚 Ver Publicaciones
            </a>

            <a href="{{ route('pilares') }}" class="btn btn-danger btn-lg px-5 py-3">
                🏛️ Ver Pilares
            </a>
        </div>
    </div>

</section>


<!-- ================= SECCIÓN CEBADA ================= -->
<section class="seccion-cebada"
    style="background-image: url('{{ asset('images/cevada.png') }}');">

    <div class="container py-5">
        <div class="row g-4 justify-content-center">

            @for ($i = 0; $i < 8; $i++)
                <div class="col-6 col-md-3 col-lg-2">
                    <img src="https://picsum.photos/300/300?random={{ $i }}"
                         class="img-fluid rounded shadow-lg img-hero"
                         alt="Equipo {{ $i }}">
                </div>
            @endfor

        </div>
    </div>

</section>


<!-- ================= ACCESOS ================= -->
<section class="container my-5">
    <h3 class="text-center mb-4">Accesos Rápidos</h3>
    <div class="row text-center">
        <!-- contenido -->
    </div>
</section>


<!-- ================= FRASE ================= -->
<section class="bg-light py-5 text-center">
    <div class="container">
        <h4 class="display-6">
            Comprometidos con la excelencia y el trabajo en equipo
        </h4>
    </div>
</section>

@endsection


