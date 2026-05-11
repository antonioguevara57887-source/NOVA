<?php
class Conexion extends PDO 
{
    private $db_type = 'mysql';
    private $host = 'localhost';
    private $db_name ='siaaa';
    private $user='root';
    private $pass ='Tigre_57887';

    public function __construct(){
    try {
        parent::__construct($this->db_type . ':host=' .
        $this->host . ';dbname=' . $this->db_name,
        $this->user, $this->pass);
    } catch (PDOException $e) {
        echo 'Ha surguido un error al conectar' .$e->getMessage();
        exit;
    }
}
}