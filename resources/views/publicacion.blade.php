@extends('layouts.app')

@section('title', 'Publicaciones - Bavaria CD Popayán')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Publicaciones</h1>

    @if($publications->isEmpty())
        <div class="alert alert-info">Aún no hay publicaciones disponibles.</div>
    @else
        <div class="row g-4">
            @foreach($publications as $publication)
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        @if($publication->image)
                            <img src="{{ asset($publication->image) }}" class="card-img-top" alt="{{ $publication->title }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $publication->title }}</h5>
                            <p class="text-muted">{{ $publication->event_date->format('d M Y') }}</p>
                            <p class="card-text">{{ $publication->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection