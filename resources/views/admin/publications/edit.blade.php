@extends('layouts.admin')

@section('title', 'Editar Publicación')

@section('content')
<div class="container-fluid mt-4">
    <h1>Editar Publicación</h1>
    @if($errors->any())
        <div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ route('admin.publicaciones.update', ['publication' => $publication->id]) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="title" value="{{ old('title', $publication->title) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $publication->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha del Evento</label>
            <input type="date" name="event_date" value="{{ old('event_date', $publication->event_date->format('Y-m-d')) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Foto</label>
            <input type="file" name="image" class="form-control">
            @if($publication->image)
                <img src="{{ asset($publication->image) }}" style="max-width:150px; margin-top:10px;" alt="Imagen previa">
            @endif
        </div>
        <button class="btn btn-danger">Actualizar</button>
        <a href="{{ route('admin.publicaciones.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection