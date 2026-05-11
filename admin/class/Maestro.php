<?php

require_once 'Conexion.php';

class Maestro
{
    private $idMaestro;
    private $nombre;
    private $apellidos;
    private $email;
    private $usuario;
    private $password;

    const TABLA = 'maestros';

    public function __construct($nombre = null, $apellidos = null, $email = null, $usuario = null, $password = null, $idMaestro = null)
    {
        $this->nombre    = $nombre;
        $this->apellidos = $apellidos;
        $this->email     = $email;
        $this->usuario   = $usuario;
        $this->password  = $password;
        $this->idMaestro = $idMaestro;
    }

    // ── Getters ────────────────────────────────────────────────────────────────
    public function getIdMaestro() { return $this->idMaestro; }
    public function getNombre()    { return $this->nombre; }
    public function getApellidos() { return $this->apellidos; }
    public function getEmail()     { return $this->email; }
    public function getUsuario()   { return $this->usuario; }
    public function getPassword()  { return $this->password; }

    // ── Setters ────────────────────────────────────────────────────────────────
    public function setIdMaestro($v) { $this->idMaestro = $v; }
    public function setNombre($v)    { $this->nombre    = $v; }
    public function setApellidos($v) { $this->apellidos = $v; }
    public function setEmail($v)     { $this->email     = $v; }
    public function setUsuario($v)   { $this->usuario   = $v; }
    public function setPassword($v)  { $this->password  = $v; }

    // ── Guardar (INSERT o UPDATE) ──────────────────────────────────────────────
    public function guardar()
    {
        $conexion = new Conexion();

        if ($this->idMaestro) {
            $consulta = $conexion->prepare(
                'UPDATE ' . self::TABLA . '
                 SET nombre = :nombre, apellidos = :apellidos,
                     email = :email, usuario = :usuario,
                     password = :password
                 WHERE id = :idMaestro'
            );
            $consulta->bindParam(':idMaestro', $this->idMaestro);
        } else {
            $consulta = $conexion->prepare(
                'INSERT INTO ' . self::TABLA . ' (nombre, apellidos, email, usuario, password)
                 VALUES (:nombre, :apellidos, :email, :usuario, :password)'
            );
        }

        $consulta->bindParam(':nombre',    $this->nombre);
        $consulta->bindParam(':apellidos', $this->apellidos);
        $consulta->bindParam(':email',     $this->email);
        $consulta->bindParam(':usuario',   $this->usuario);
        $consulta->bindParam(':password',  $this->password);

        if ($consulta->execute()) {
            if (!$this->idMaestro) {
                $this->idMaestro = $conexion->lastInsertId();
            }
            $conexion = null;
            return true;
        }
        $conexion = null;
        return false;
    }

    // ── Eliminar ───────────────────────────────────────────────────────────────
    public function eliminar()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('DELETE FROM ' . self::TABLA . ' WHERE id = :idMaestro');
        $consulta->bindParam(':idMaestro', $this->idMaestro);
        $consulta->execute();
        $conexion = null;
    }

    // ── Buscar por ID ──────────────────────────────────────────────────────────
    public static function buscarPorId($idMaestro)
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare(
            'SELECT nombre, apellidos, email, usuario, password
             FROM ' . self::TABLA . ' WHERE id = :idMaestro'
        );
        $consulta->bindParam(':idMaestro', $idMaestro);
        $consulta->execute();
        $registro = $consulta->fetch(PDO::FETCH_ASSOC);
        $conexion = null;

        if ($registro) {
            return new self(
                $registro['nombre'],
                $registro['apellidos'],
                $registro['email'],
                $registro['usuario'],
                $registro['password'],
                $idMaestro
            );
        }
        return false;
    }

    // ── Recuperar todos ────────────────────────────────────────────────────────
    public static function recuperarTodos()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare(
            'SELECT id, nombre, apellidos, email, usuario, password
             FROM ' . self::TABLA . '
             ORDER BY apellidos, nombre'
        );
        $consulta->execute();
        $registros = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $conexion  = null;
        return $registros;
    }
}
