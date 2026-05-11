<?php
class Conexion extends PDO
{
    private $db_type = 'mysql';
    private $host     = 'localhost';
    private $db_name  = 'siaa';
    private $user     = 'root';
    private $pass     = '';          // Cambia si tu XAMPP tiene contraseña

    public function __construct()
    {
        try {
            parent::__construct(
                $this->db_type . ':host=' . $this->host . ';dbname=' . $this->db_name . ';charset=utf8',
                $this->user,
                $this->pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Error de conexión: ' . $e->getMessage()]));
        }
    }
}
