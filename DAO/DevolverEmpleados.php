<?php
require_once('../BO/conexion.php');

class DevolverEmpleados extends Conexion {

    public function __construct() {
        parent::__construct(); 
    }

    public function get_empleado() {
        $resultado = $this->conexion_db->query('SELECT * FROM persona');
        $empleados = $resultado->fetch_all(MYSQLI_ASSOC);
        return $empleados;
    }

    public function insert_empleados($nombre, $estatus) {
        $stmt = $this->conexion_db->prepare("INSERT INTO persona (Nombre, Etatus) VALUES (?, ?)");
        if ($stmt === false) {
            return false;
        }
        $stmt->bind_param("ss", $nombre, $estatus);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
?>
