@extends('layouts.app')

@section('title', 'Organigrama - Bavaria CD Popayán')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Organigrama</h1>

    @if($members->isEmpty())
        <div class="alert alert-info">Aún no hay miembros registrados.</div>
    @else
        <div class="row g-4">
            @foreach(['OL','UC'] as $group)
                <div class="col-12">
                    <h3>{{ $group }} ({{ $members->where('group',$group)->count() }})</h3>
                </div>
                @foreach($members->where('group', $group) as $member)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            @if($member->photo)
                                <img src="{{ asset($member->photo) }}" class="card-img-top" alt="{{ $member->name }}">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $member->name }}</h5>
                                <p class="card-subtitle mb-2 text-muted">{{ $member->role }}</p>
                                <p class="small">Líder: {{ optional($member->leader)->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    @endif
</div>
@endsection