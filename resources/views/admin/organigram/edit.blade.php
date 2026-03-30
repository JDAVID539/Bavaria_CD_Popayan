@extends('layouts.app')

@section('title', 'Editar Miembro de Organigrama')

@section('content')
<div class="container mt-4">
    <h1>Editar Miembro</h1>

    @if($errors->any())
        <div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.organigrama.update', $organigram) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" value="{{ old('name', $organigram->name) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Puesto</label>
            <input type="text" name="role" value="{{ old('role', $organigram->role) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Grupo</label>
            <select name="group" class="form-control" required>
                <option value="OL" {{ old('group', $organigram->group) == 'OL' ? 'selected' : '' }}>OL</option>
                <option value="UC" {{ old('group', $organigram->group) == 'UC' ? 'selected' : '' }}>UC</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Líder (opcional)</label>
            <select name="leader_id" class="form-control">
                <option value="">-- Ninguno --</option>
                @foreach($leaders as $leader)
                    <option value="{{ $leader->id }}" {{ old('leader_id', $organigram->leader_id) == $leader->id ? 'selected' : '' }}>{{ $leader->name }} ({{ $leader->group }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto</label>
            <input type="file" name="photo" class="form-control">
            @if($organigram->photo)
                <img src="{{ asset($organigram->photo) }}" style="max-width:120px;margin-top:10px;" alt="Foto">
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Orden</label>
            <input type="number" name="order" value="{{ old('order', $organigram->order) }}" class="form-control">
        </div>

        <button class="btn btn-danger">Actualizar</button>
        <a href="{{ route('admin.organigrama.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection