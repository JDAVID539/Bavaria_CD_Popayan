@extends('layouts.app')

@section('title', 'Organigrama Admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Organigrama</h1>
        <a href="{{ route('admin.organigrama.create') }}" class="btn btn-danger">+ Nuevo miembro</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Puesto</th>
                <th>Grupo</th>
                <th>Líder</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $member)
                <tr>
                    <td>{{ $member->id }}</td>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->role }}</td>
                    <td>{{ $member->group }}</td>
                    <td>{{ optional($member->leader)->name ?? '---' }}</td>
                    <td>
                        <a href="{{ route('admin.organigrama.edit', $member) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('admin.organigrama.destroy', $member) }}" method="POST" style="display:inline;" onsubmit="return confirm('Eliminar miembro?')">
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