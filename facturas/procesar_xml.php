<?php
// Conexión a la BD (ajusta tus valores)
$db = new mysqli('31.170.167.52', 'u826340212_edoresultados', 'Cwo9982061148.', 'u826340212_edoresultados');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['xmlfile'])) {
    $file = $_FILES['xmlfile']['tmp_name'];
    if (!$file) {
        die("Error al subir el archivo.");
    }
    $xml = simplexml_load_file($file);
    if (!$xml) {
        die("XML inválido.");
    }

    // Namespaces CFDI
    $ns = $xml->getNamespaces(true);
    $cfdi = $xml->children($ns['cfdi']);

    $comprobante = $cfdi;
    $emisor = $cfdi->Emisor;
    $receptor = $cfdi->Receptor;

    // Extrae los datos principales
    $fecha = (string)$comprobante['Fecha'];
    $factura = (string)$comprobante['Folio'];
    $razon_social = (string)$emisor['Nombre'];
    $vendedor = (string)$emisor['Rfc'];
    $producto_servicio = '';
    $metodo_pago = (string)$comprobante['MetodoPago'];
    $monto = (float)$comprobante['Total'];

    // Extrae el nombre del primer concepto (producto/servicio)
    if (isset($cfdi->Conceptos->Concepto)) {
        $concepto = $cfdi->Conceptos->Concepto;
        $producto_servicio = (string)$concepto['Descripcion'];
    }

    // Inserta en la tabla facturas
    $stmt = $db->prepare("INSERT INTO facturas (fecha, factura, razon_social, vendedor, producto_servicio, monto, metodo_pago)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $fecha, $factura, $razon_social, $vendedor, $producto_servicio, $monto, $metodo_pago);

    if ($stmt->execute()) {
        $msg = "Factura guardada correctamente.";
    } else {
        $msg = "Error al guardar: " . $stmt->error;
    }
    $stmt->close();
    $db->close();
} else {
    $msg = "No se recibió archivo XML.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado subida XML</title>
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
        <section class="dashboard-card" style="max-width:500px;padding:32px;">
            <h2>Resultado</h2>
            <p><?php echo $msg; ?></p>
            <a class="btn-year" href="subir.php">Subir otra factura</a>
            <a class="btn-year" href="index.php" style="background:#59c1fa;margin-left:8px;">Ver todas las facturas</a>
        </section>
    </main>
</body>
</html>