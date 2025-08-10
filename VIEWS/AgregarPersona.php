<?php
require_once('../DAO/DevolverEmpleados.php');
$empleados = new DevolverEmpleados();

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre'] ?? '');
    $estatus = trim($_POST['estatus'] ?? '');

    if ($nombre === '' || $estatus === '') {
        $mensaje = 'Completa todos los campos.';
    } else {
        $ok = $empleados->insert_empleados($nombre, $estatus);
        $mensaje = $ok ? 'Persona insertada correctamente.' : 'No se pudo insertar.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar persona</title>
</head>
<body>
    <h1>Agregar persona</h1>

    <?php if ($mensaje): ?>
        <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label>
            Nombre:
            <input type="text" name="nombre" required>
        </label>
        <br><br>
        <label>
            Estatus:
            <select name="estatus" required>
                <option value="">-- Selecciona --</option>
                <option value="Activo">Activo</option>
                <option value="Inactivo">Inactivo</option>
            </select>
        </label>
        <br><br>
        <button type="submit">Guardar</button>
    </form>

    <p><a href="ListaDeDatos.php">Volver a la lista</a></p>
</body>
</html>
