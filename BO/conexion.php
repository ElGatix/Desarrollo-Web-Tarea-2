<?php
require_once __DIR__ . '/config.php';

class Conexion {
    /** @var mysqli */
    protected $conexion_db;

    public function __construct() {
        $this->conexion_db = new mysqli(DB_HOST, DB_USUARIO, DB_CONTRA, DB_NOMBRE, DB_PUERTO);

        if ($this->conexion_db->connect_errno) {
            throw new RuntimeException('Error de conexión: ' . $this->conexion_db->connect_error);
        }

        $this->conexion_db->set_charset(DB_CHARSET);
    }
}
