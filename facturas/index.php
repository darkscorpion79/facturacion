<?php
include '../bancos/db.php';
$res = $conn->query("SELECT * FROM facturas ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Facturas</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="header">
        <div class="header-left">
            <img src="../img/LOGOCWOB.png" alt="Logo">
            <h1>Plataforma de Cobranza</h1>
        </div>
        <div class="header-right">
            <a href="../index.php">Dashboard</a>
            <a href="index.php" class="active">Facturas</a>
            <a href="../bancos/index.php">Bancos</a>
        </div>
    </div>
    <main style="display:flex;justify-content:center;">
        <section class="dashboard-card" style="max-width:950px;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <h2>Facturas</h2>
                <a href="subir.php" class="btn-year" style="background:#f26522;">Subir XML</a>
            </div>
            <table style="width:100%;margin-top:18px;border-collapse:collapse;">
                <thead>
                    <tr style="background:#fff2e5;">
                        <th>Fecha</th>
                        <th>Folio</th>
                        <th>Razón Social</th>
                        <th>Vendedor (RFC)</th>
                        <th>Producto/Servicio</th>
                        <th>Monto</th>
                        <th>Método Pago</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $res->fetch_assoc()): ?>
                    <tr style="border-bottom:1px solid #eee;">
                        <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                        <td><?php echo htmlspecialchars($row['factura']); ?></td>
                        <td><?php echo htmlspecialchars($row['razon_social']); ?></td>
                        <td><?php echo htmlspecialchars($row['vendedor']); ?></td>
                        <td><?php echo htmlspecialchars($row['producto_servicio']); ?></td>
                        <td>$<?php echo number_format($row['monto'],2); ?></td>
                        <td><?php echo htmlspecialchars($row['metodo_pago']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>