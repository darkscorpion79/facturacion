<?php
include 'db.php';

$id = intval($_POST['id']);
$field = $_POST['field'];
$value = $_POST['value'];

// Validar que solo se puedan editar los campos permitidos
$permitidos = ['factura', 'descripcion_gastos_ingresos', 'complemento_portales'];
if (!in_array($field, $permitidos)) {
    http_response_code(403);
    echo "Campo no permitido";
    exit;
}

$sql = "UPDATE bancos SET $field=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $value, $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "OK";
} else {
    http_response_code(500);
    echo "Error al guardar";
}
?>