<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Hospital</title>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 50%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th {
            background-color: #4CAF50; /* Color verde llamativo para la cabecera */
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        /* Efecto cebra para filas alternas */
        tr:nth-child(even) {
            background-color: #f2f2f2; 
        }
        .alerta {
            color: #d9534f;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php
include 'conn.php';

$sqlEmpleado = $con->query("SELECT * FROM empleados");

if ($sqlEmpleado === false) {
    die("Error en la consulta sql empleados: " . $con->error);
}

if ($sqlEmpleado->num_rows == 0) {
    echo "<p class='alerta'>No hay datos de empleados</p>";
} else {
    ?>
    <h2>Tabla de Empleados</h2>
    <table>
        <thead>
            <tr>
                <th>ID Empleado</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Teléfono</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while($fila = $sqlEmpleado->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $fila["id_E"]; ?></td>
                    <td><?php echo $fila["Nombre_E"]; ?></td>
                    <td><?php echo $fila["Edad"]; ?></td>
                    <td><?php echo $fila["Telefono"]; ?></td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
    <?php
}
?>

<br>

<?php

$sqlVentas = $con->query("SELECT * FROM ventas");

if ($sqlVentas === false) {
    die("Error en la consulta sql ventas: " . $con->error);
}

if ($sqlVentas->num_rows == 0) {
    echo "<p class='alerta'>No hay datos de ventas</p>";
} else {
    ?>
    <h2>Tabla de Ventas</h2>
    <table>
        <thead>
            <tr>
                <th>ID Venta</th>
                <th>Motivo</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while($fila = $sqlVentas->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $fila["Id_V"]; ?></td>
                    <td><?php echo $fila["Motivo"]; ?></td>
                    <td><?php echo $fila["Precio"]; ?></td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
    <?php
}
?>

</body>
</html>