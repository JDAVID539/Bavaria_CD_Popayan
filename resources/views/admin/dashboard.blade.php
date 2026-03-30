<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Bavaria</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { background: #1e293b; height: 100vh; position: fixed; width: 250px; }
        .sidebar a { color: white; padding: 15px; display: block; }
        .sidebar a:hover { background: #334155; }
        .content { margin-left: 250px; padding: 20px; }
        .card-modulo { transition: all 0.3s; }
        .card-modulo:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- SIDEBAR MÓDULOS -->
        <div class="sidebar p-3">
            <div class="mb-4">
                <img src="{{ asset('images/logo bavaria.jpeg') }}" alt="Bavaria Logo" style="max-width: 160px; width: 100%; height: auto; display: block;" />
            </div>
            <a href="/admin/dashboard" class="active"><i>📊 Dashboard</i></a>
            <a href="/admin/users"><i>👥 Usuarios</i></a>
            <a href="{{ route('admin.publicaciones.index') }}"><i>📰 Publicaciones</i></a>
            <a href="/admin/pedidos"><i>🚚 Pedidos</i></a>
            <a href="/admin/pilares"><i>🏗️ Pilares</i></a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-link text-white p-0" style="text-decoration:none;">🚪 Cerrar Sesión</button>
            </form>
        </div>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="content flex-grow-1">
            <header class="bg-white shadow-sm p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>📈 Dashboard Admin</h2>
                    <div>
                        <span class="badge bg-success me-2">Online</span>
                        <span>Admin: {{ Auth::user()->name ?? 'Usuario' }}</span>
                    </div>
                </div>
            </header>

            <!-- MÓDULOS PRINCIPALES -->
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card card-modulo bg-primary text-white h-100">
                        <div class="card-body">
                            <h5>👥 Usuarios</h5>
                            <h3>247</h3>
                            <small>+12% este mes</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-modulo bg-success text-white h-100">
                        <div class="card-body">
                            <h5>📰 Publicaciones</h5>
                            <h3>{{ App\Models\Publication::count() }}</h3>
                            <small>Gestiona tus noticias</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-modulo bg-warning text-dark h-100">
                        <div class="card-body">
                            <h5>🚚 Pedidos</h5>
                            <h3>89</h3>
                            <small>23 pendientes</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-modulo bg-info text-white h-100">
                        <div class="card-body">
                            <h5>💰 Ventas</h5>
                            <h3>$45,230</h3>
                            <small>+$3,200</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- GRÁFICOS & REPORTES -->
            <div class="row mt-5">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5>Ventas Mensuales</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="ventasChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Top Productos</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li>Cerveza Águila <span class="float-end">1,234</span></li>
                                <li>Cerveza Bavaria <span class="float-end">987</span></li>
                                <li>Club Colombia <span class="float-end">654</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Gráfico simple
        new Chart(document.getElementById('ventasChart'), {
            type: 'line',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                datasets: [{
                    label: 'Ventas',
                    data: [12000, 19000, 15000, 25000, 22000, 30000],
                    borderColor: '#f1c40f',
                    backgroundColor: 'rgba(241, 196, 15, 0.1)',
                    tension: 0.4
                }]
            }
        });
    </script>
</body>
</html>



