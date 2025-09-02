<?php
include 'db.php';

$result = $conn->query("SELECT * FROM bancos ORDER BY fecha_operacion DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Movimientos Bancarios</title>
    <link rel="stylesheet" href="style.css">
    <!-- DataTables y jQuery -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.jqueryui.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
</head>
<body>
    <div class="header">
		<img src="../img/LOGOCWOB.png" alt="Logo">
		<div class="header-left">			
			<h1>Bancos</h1>
		</div>
		<div class="header-left">
			<a href="../index.php">Dashboard</a>
			<a href="index.php" class="active">Bancos</a>
			<a href="../facturas/index.php">Facturas</a>
		</div>
	</div>
    <div class="main-content">
        <h2>Movimientos Bancarios</h2>
        <?php if (isset($_GET['msg'])) echo "<p class='success'>{$_GET['msg']}</p>"; ?>
        <a href="upload.php">Subir nuevo archivo</a>
        <table id="tabla-cobranza" class="display">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cuenta</th>
                    <th>Fecha</th>
                    <th>Movimiento</th>
                    <th>Descripcion</th>
                    <th>Descripcion Detallada</th>
                    <th>Depositos</th>
                    <th>Retiros</th>
                    <th>Saldo</th>
                    <th>Factura</th>
                    <th>Descripcion Gastos/Ingresos</th>
                    <th>Complemento Portales</th>
                    
                </tr>
                <tr>
                    <th><input type="text" placeholder="🔎 ID" /></th>
                    <th><input type="text" placeholder="🔎 Cuenta" /></th>
                    <th><input type="text" placeholder="🔎 Fecha" /></th>
                    <th><input type="text" placeholder="🔎 Movimiento" /></th>
                    <th><input type="text" placeholder="🔎 Descripción" /></th>
                    <th><input type="text" placeholder="🔎 Detallada" /></th>
                    <th><input type="text" placeholder="🔎 Depósitos" /></th>
                    <th><input type="text" placeholder="🔎 Retiros" /></th>
                    <th><input type="text" placeholder="🔎 Saldo" /></th>
                    <th><input type="text" placeholder="🔎 Factura" /></th>
                    <th><input type="text" placeholder="🔎 Desc. Gastos/Ing." /></th>
                    <th><input type="text" placeholder="🔎 Complemento" /></th>
                    
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['cuenta']) ?></td>
                    <td><?= $row['fecha_operacion'] ?></td>
                    <td><?= htmlspecialchars($row['movimiento']) ?></td>
                    <td><?= htmlspecialchars($row['descripcion']) ?></td>
                    <td><?= htmlspecialchars($row['descripcion_detallada']) ?></td>
                    <td><?= number_format($row['depositos'],2) ?></td>
                    <td><?= number_format($row['retiros'],2) ?></td>
                    <td><?= number_format($row['saldo'],2) ?></td>
                    <td class="editable" data-id="<?= $row['id'] ?>" data-field="factura"><?= htmlspecialchars($row['factura']) ?></td>
                    <td class="editable" data-id="<?= $row['id'] ?>" data-field="descripcion_gastos_ingresos"><?= htmlspecialchars($row['descripcion_gastos_ingresos']) ?></td>
                    <td class="editable" data-id="<?= $row['id'] ?>" data-field="complemento_portales"><?= htmlspecialchars($row['complemento_portales']) ?></td>
                    
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <script>
    // DataTables filtro por columna
    $(document).ready(function() {
        var tabla = $('#tabla-cobranza').DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/es-MX.json"
            },
            pageLength: 25,
            orderCellsTop: true,
            fixedHeader: true
        });

        // Filtros individuales por columna
        $('#tabla-cobranza thead tr:eq(1) th').each(function (i) {
            $('input', this).on('keyup change', function () {
                if (tabla.column(i).search() !== this.value) {
                    tabla.column(i).search(this.value).draw();
                }
            });
        });

        // Edición en línea
        document.querySelectorAll('.editable').forEach(function(cell) {
            cell.addEventListener('click', function() {
                if (cell.querySelector('input')) return;
                var valor = cell.textContent;
                var input = document.createElement('input');
                input.type = 'text';
                input.value = valor;
                cell.textContent = '';
                cell.appendChild(input);
                input.focus();

                input.addEventListener('blur', guardar);
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') guardar();
                    if (e.key === 'Escape') cell.textContent = valor;
                });

                function guardar() {
                    var nuevoValor = input.value;
                    cell.textContent = nuevoValor;
                    if (nuevoValor !== valor) {
                        // AJAX
                        var xhr = new XMLHttpRequest();
                        xhr.open('POST', 'edit_inline.php', true);
                        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                        xhr.onload = function() {
                            if (xhr.status !== 200) {
                                alert('Error al guardar');
                                cell.textContent = valor;
                            }
                        };
                        xhr.send('id=' + cell.getAttribute('data-id') +
                                 '&field=' + cell.getAttribute('data-field') +
                                 '&value=' + encodeURIComponent(nuevoValor));
                    }
                }
            });
        });
    });
    </script>
</body>
</html>