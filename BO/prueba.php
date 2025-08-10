<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$cn = new mysqli('127.0.0.1', 'root', '', 'buscarpersona', 3307);
if ($cn->connect_errno) {
    die('Fallo conexión: (' . $cn->connect_errno . ') ' . $cn->connect_error);
}
echo 'Conectado OK';
$cn->close();
