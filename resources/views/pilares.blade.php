@extends('layouts.app')

@section('title', 'Pilares - Bavaria CD Popayán')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pilares.css') }}">
@endsection

@section('content')
<div class="pilares-wrapper">
  <div class="circulo-container">

    @php
      $cards = [
        [
          'titulo' => 'People',
          'img' => 'https://tse4.mm.bing.net/th/id/OIP.XgYwwm7AJJJHkEZ1YEG86QHaFX?pid=Api&P=0&h=180',
          'descripcion' => 'Nuestro equipo está compuesto por profesionales altamente capacitados y comprometidos con la excelencia. Cada miembro aporta su experiencia y dedicación para garantizar el mejor servicio.'
        ],
        [
          'titulo' => 'Seguridad',
          'img' => 'https://tse4.mm.bing.net/th/id/OIP.VhGaC3hmi5Whd0eCSkRjwgHaD4?pid=Api&P=0&h=180',
          'descripcion' => 'Implementamos los más altos estándares de seguridad en todas nuestras operaciones. Proteger a nuestros clientes y colaboradores es nuestra prioridad fundamental.'
        ],
        [
          'titulo' => 'Flota',
          'img' => 'https://caracoltv.brightspotcdn.com/dims4/default/3dcf4f6/2147483647/strip/true/crop/640x336+0+47/resize/1200x630!/quality/90/?url=https:%2F%2Fcaracol-brightspot.s3-us-west-2.amazonaws.com%2Fassets%2Fnoticias%2Fbabaria_0.png',
          'descripcion' => 'Disponemos de una flota moderna y bien mantenida que garantiza entregas rápidas y seguras. Nuestros vehículos son equipados con la última tecnología de rastreo.'
        ],
        [
          'titulo' => 'Almacén',
          'img' => 'https://tse1.mm.bing.net/th/id/OIP.4e1U8SPF7Os5r9E78QJOFAHaFk?pid=Api&P=0&h=180',
          'descripcion' => 'Nuestras instalaciones de almacenamiento están diseñadas con tecnología de punta. Mantenemos los más altos estándares de organización y control de inventario.'
        ],
        [
          'titulo' => 'Reparto',
          'img' => 'https://tse4.mm.bing.net/th/id/OIP.FZQjdeVQw1vlK_1nTvrv3AHaFf?pid=Api&P=0&h=180',
          'descripcion' => 'Contamos con un sistema de reparto eficiente que asegura la entrega puntual de todos nuestros productos. Nuestros distribuidores son capacitados constantemente.'
        ],
      ];
    @endphp

    @foreach ($cards as $card)
      <div class="card-item item-{{ $loop->index }}" data-pilar="{{ $loop->index }}" data-titulo="{{ $card['titulo'] }}" data-descripcion="{{ $card['descripcion'] }}">
        <div class="card-pro-circulo">
          <img src="{{ $card['img'] }}" alt="{{ $card['titulo'] }}">
          <div class="card-overlay">
            <h4>{{ $card['titulo'] }}</h4>
          </div>
        </div>
      </div>
    @endforeach

    <div class="circulo-center">
      <h2>Pilares</h2>
    </div>

  </div>

  <!-- Sección de información del pilar seleccionado -->
  <div class="pilar-info-container" id="pilarInfo" style="display: none;">
    <div class="container mt-5">
      <div class="row">
        <div class="col-lg-8 mx-auto">
          <button class="btn btn-close-info" id="closeBtn" onclick="closePilarInfo()">✕</button>
          <div class="pilar-info-content">
            <h2 id="pilarTitulo"></h2>
            <p id="pilarDescripcion"></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('js/pilares.js') }}"></script>
@endsection