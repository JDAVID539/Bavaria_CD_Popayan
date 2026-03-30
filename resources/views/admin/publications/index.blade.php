@extends('layouts.admin')

@section('title', 'Publicaciones Admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Publicaciones</h1>
        <a href="{{ route('admin.publicaciones.create') }}" class="btn btn-danger">+ Nueva publicación</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Fecha</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($publications as $publication)
                <tr>
                    <td>{{ $publication->id }}</td>
                    <td>{{ $publication->title }}</td>
                    <td>{{ optional($publication->event_date)->format('Y-m-d') }}</td>
                    <td>
                        @if($publication->image)
                            <img src="{{ asset($publication->image) }}" alt="Imagen" style="width:80px; border-radius:8px;" />
                        @else
                            sin imagen
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.publicaciones.edit', ['publication' => $publication->id]) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('admin.publicaciones.destroy', ['publication' => $publication->id]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Eliminar publicación?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
