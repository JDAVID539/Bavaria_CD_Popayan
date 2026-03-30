<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard - Bavaria')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #f8fafc;
        }
        .sidebar { background: #1e293b; height: 100vh; position: fixed; width: 250px; }
        .sidebar a { color: white; padding: 15px; display: block; text-decoration: none; }
        .sidebar a.active, .sidebar a:hover { background: #334155; }
        .content { margin-left: 250px; padding: 20px; min-height: 100vh; }
        .card-modulo { transition: all 0.3s; }
        .card-modulo:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .admin-header { background: #fff; border-radius: 16px; }
    </style>
    @yield('head')
</head>
<body>
    <div class="d-flex">
        <div class="sidebar p-3">
            <div class="mb-4">
                <img src="{{ asset('images/logo bavaria.jpeg') }}" alt="Bavaria Logo" style="max-width: 160px; width: 100%; height: auto; display: block;" />
            </div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i>📊 Dashboard</i></a>
            <a href="{{ route('admin.publicaciones.index') }}" class="{{ request()->routeIs('admin.publicaciones.*') ? 'active' : '' }}"><i>📰 Publicaciones</i></a>
            <a href="/admin/users"><i>👥 Usuarios</i></a>
            <a href="/admin/pedidos"><i>🚚 Pedidos</i></a>
            <a href="/admin/pilares"><i>🏗️ Pilares</i></a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline; margin-top:20px;">
                @csrf
                <button type="submit" class="btn btn-link text-white p-0" style="text-decoration:none;">🚪 Cerrar Sesión</button>
            </form>
        </div>

        <div class="content flex-grow-1">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
