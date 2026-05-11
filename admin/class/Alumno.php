<?php

require_once 'Conexion.php';

class Alumno
{
    private $idAlumno;
    private $numeroControl;
    private $nombre;
    private $apellidos;
    private $email;
    private $celular;
    private $idGrupo;

    const TABLA = 'alumnos';

    public function __construct($numeroControl = null, $nombre = null, $apellidos = null, $email = null, $celular = null, $idGrupo = null, $idAlumno = null)
    {
        $this->numeroControl = $numeroControl;
        $this->nombre        = $nombre;
        $this->apellidos     = $apellidos;
        $this->email         = $email;
        $this->celular       = $celular;
        $this->idGrupo       = $idGrupo;
        $this->idAlumno      = $idAlumno;
    }

    // ── Getters ────────────────────────────────────────────────────────────────
    public function getIdAlumno()     { return $this->idAlumno; }
    public function getNumeroControl(){ return $this->numeroControl; }
    public function getNombre()       { return $this->nombre; }
    public function getApellidos()    { return $this->apellidos; }
    public function getEmail()        { return $this->email; }
    public function getCelular()      { return $this->celular; }
    public function getIdGrupo()      { return $this->idGrupo; }

    // ── Setters ────────────────────────────────────────────────────────────────
    public function setIdAlumno($v)      { $this->idAlumno      = $v; }
    public function setNumeroControl($v) { $this->numeroControl = $v; }
    public function setNombre($v)        { $this->nombre        = $v; }
    public function setApellidos($v)     { $this->apellidos     = $v; }
    public function setEmail($v)         { $this->email         = $v; }
    public function setCelular($v)       { $this->celular       = $v; }
    public function setIdGrupo($v)       { $this->idGrupo       = $v; }

    // ── Guardar (INSERT o UPDATE) ──────────────────────────────────────────────
    public function guardar()
    {
        $conexion = new Conexion();

        if ($this->idAlumno) {
            // UPDATE
            $consulta = $conexion->prepare(
                'UPDATE ' . self::TABLA . '
                 SET numero_control = :numeroControl,
                     nombre         = :nombre,
                     apellidos      = :apellidos,
                     email          = :email,
                     celular        = :celular,
                     grupo_id       = :idGrupo
                 WHERE id = :idAlumno'
            );
            $consulta->bindParam(':idAlumno', $this->idAlumno);
        } else {
            // INSERT
            $consulta = $conexion->prepare(
                'INSERT INTO ' . self::TABLA . '
                 (numero_control, nombre, apellidos, email, celular, grupo_id)
                 VALUES (:numeroControl, :nombre, :apellidos, :email, :celular, :idGrupo)'
            );
        }

        $consulta->bindParam(':numeroControl', $this->numeroControl);
        $consulta->bindParam(':nombre',        $this->nombre);
        $consulta->bindParam(':apellidos',     $this->apellidos);
        $consulta->bindParam(':email',         $this->email);
        $consulta->bindParam(':celular',       $this->celular);
        $consulta->bindParam(':idGrupo',       $this->idGrupo);

        if ($consulta->execute()) {
            if (!$this->idAlumno) {
                $this->idAlumno = $conexion->lastInsertId();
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
        $consulta = $conexion->prepare('DELETE FROM ' . self::TABLA . ' WHERE id = :idAlumno');
        $consulta->bindParam(':idAlumno', $this->idAlumno);
        $consulta->execute();
        $conexion = null;
    }

    // ── Buscar por ID ──────────────────────────────────────────────────────────
    public static function buscarPorId($idAlumno)
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare(
            'SELECT numero_control, nombre, apellidos, email, celular, grupo_id
             FROM ' . self::TABLA . ' WHERE id = :idAlumno'
        );
        $consulta->bindParam(':idAlumno', $idAlumno);
        $consulta->execute();
        $registro = $consulta->fetch(PDO::FETCH_ASSOC);
        $conexion = null;

        if ($registro) {
            return new self(
                $registro['numero_control'],
                $registro['nombre'],
                $registro['apellidos'],
                $registro['email'],
                $registro['celular'],
                $registro['grupo_id'],
                $idAlumno
            );
        }
        return false;
    }

    // ── Recuperar todos (con nombre de grupo) ──────────────────────────────────
    public static function recuperarTodos()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare(
            'SELECT a.id, a.numero_control, a.nombre, a.apellidos, a.email, a.celular,
                    g.nombre AS grupo, g.semestre
             FROM alumnos a
             LEFT JOIN grupos g ON a.grupo_id = g.id
             ORDER BY a.apellidos, a.nombre'
        );
        $consulta->execute();
        $registros = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $conexion  = null;
        return $registros;
    }

    // ── Recuperar todos los grupos (para el <select>) ──────────────────────────
    public static function obtenerGrupos()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('SELECT id, nombre, semestre FROM grupos ORDER BY semestre, nombre');
        $consulta->execute();
        $registros = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $conexion  = null;
        return $registros;
    }
}
