<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Plataforma de Facturación</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header class="topbar">
        <div class="topbar-left">
            <img src="img/LOGOCWOB.png" alt="Logo" class="topbar-logo">
            <span class="topbar-title">Estado de Facturación</span>
        </div>
        <nav class="topbar-nav">
            <a href="#" class="active">Dashboard Mensual</a>
            <a href="bancos/index.php">Bancos</a>
            <a href="#">Facturas</a>
            
        </nav>
        <div class="topbar-right">
            <button class="btn-exit">Salir</button>
        </div>
    </header>

    <main>
        <section class="dashboard-card">
            <div class="dashboard-header">
                <h2>Dashboard Anual</h2>
                <div class="dashboard-year">
                    <span>Año:</span>
                    <input type="number" value="2025" min="2000" max="2100" class="year-input">
                    <button class="btn-year">Ver año</button>
                </div>
            </div>
            <div class="dashboard-months">
                <!-- Tarjeta para cada mes -->
                <div class="month-card">
                    <h3>Enero</h3>
                    <div class="chart-legend">
                        <span class="legend emitidas"></span> Facturas Emitidas
                        <span class="legend cobradas"></span> Facturas Cobradas
                    </div>
                    <canvas id="chart-enero"></canvas>
                </div>
                <div class="month-card">
                    <h3>Febrero</h3>
                    <div class="chart-legend">
                        <span class="legend emitidas"></span> Facturas Emitidas
                        <span class="legend cobradas"></span> Facturas Cobradas
                    </div>
                    <canvas id="chart-febrero"></canvas>
                </div>
                <!-- Repite para cada mes hasta Diciembre -->
                <!-- ... -->
            </div>
        </section>
    </main>

    <script>
    // Ejemplo para Enero (llena con tus datos reales)
    const ctxEnero = document.getElementById('chart-enero').getContext('2d');
    new Chart(ctxEnero, {
        type: 'bar',
        data: {
            labels: ['1', '5', '10', '15', '20', '25', '31'],
            datasets: [
                {
                    label: 'Facturas Emitidas',
                    backgroundColor: '#72c59a',
                    data: [3000, 5000, 2500, 8000, 7000, 6000, 4000],
                },
                {
                    label: 'Facturas Cobradas',
                    backgroundColor: '#f2994a',
                    data: [2000, 4000, 2000, 7000, 6000, 5000, 3500],
                }
            ]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
    // Repite para los demás meses cambiando el id y los datos
    </script>
</body>
</html>