<!DOCTYPE html>
<html lang="en">

<?php
    require_once('../DAO/DevolverEmpleados.php');
    $empleados = new DevolverEmpleados();
    $array_empleados = $empleados->get_empleado();
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de datos</title>
</head>
<body>
    <title>Datos de los empleados</title>
    <p>Lista de Empleados</p>
    <div id ="muestra">
        <table border=1>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Estatus</th>
            </tr>
           <?php
                foreach ($array_empleados as $elementos) {
                    echo "<tr>";
                    echo "<td>" . $elementos['codigo'] . "</td>";
                    echo "<td>" . $elementos['Nombre'] . "</td>";
                    echo "<td>" . $elementos['Etatus'] . "</td>";
                    echo "</tr>";
                }
            ?>
        </table>
    </div>


    
</body>
</html>