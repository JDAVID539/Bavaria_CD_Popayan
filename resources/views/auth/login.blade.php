@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/auth-login.css') }}">
@endsection

@section('content')
<section class="login-page">
    <div class="login-panel">
        <div class="login-info">
            <div class="login-info-content">
                <h1>¿QUÉ ES Bavaria?</h1>
                <p>Ser parte de Bavaria es una experiencia que trasciende el tiempo. Con este panel puedes administrar publicaciones y organizar el contenido de tu equipo.</p>
                <a href="{{ url('/') }}" class="btn btn-secondary">Ver sitio público</a>
            </div>
        </div>

        <div class="login-card">
            <div class="mb-4">
                <h2 class="title">ACCEDE A TU CUENTA</h2>
                <p class="subtitle">Ingresa tu usuario y contraseña para iniciar sesión y gestionar el panel administrativo.</p>
            </div>

            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-bold">Correo electrónico</label>
                    <input type="email" name="email" required class="form-control" placeholder="Escribe tu correo electrónico" value="{{ old('email') }}">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Contraseña</label>
                    <input type="password" name="password" required class="form-control" placeholder="Escribe tu contraseña">
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Recordarme</label>
                </div>

                <button type="submit" class="btn btn-login w-100">Ingresar</button>
            </form>

            <div class="login-footer mt-4">
                <p class="mb-0">¿Olvidaste tu contraseña? <a href="#">Recuperar ahora</a></p>
            </div>
        </div>
    </div>
</section>
@endsection

