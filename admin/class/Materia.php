<?php

require_once 'Conexion.php';

class Materia
{
    private $idMateria;
    private $nombre;

    const TABLA = 'materias';

    public function __construct($nombre = null, $idMateria = null)
    {
        $this->nombre    = $nombre;
        $this->idMateria = $idMateria;
    }

    // ── Getters ────────────────────────────────────────────────────────────────
    public function getIdMateria() { return $this->idMateria; }
    public function getNombre()    { return $this->nombre; }

    // ── Setters ────────────────────────────────────────────────────────────────
    public function setIdMateria($v) { $this->idMateria = $v; }
    public function setNombre($v)    { $this->nombre    = $v; }

    // ── Guardar (INSERT o UPDATE) ──────────────────────────────────────────────
    public function guardar()
    {
        $conexion = new Conexion();

        if ($this->idMateria) {
            $consulta = $conexion->prepare(
                'UPDATE ' . self::TABLA . ' SET nombre = :nombre WHERE id = :idMateria'
            );
            $consulta->bindParam(':idMateria', $this->idMateria);
        } else {
            $consulta = $conexion->prepare(
                'INSERT INTO ' . self::TABLA . ' (nombre) VALUES (:nombre)'
            );
        }

        $consulta->bindParam(':nombre', $this->nombre);

        if ($consulta->execute()) {
            if (!$this->idMateria) {
                $this->idMateria = $conexion->lastInsertId();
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
        $consulta = $conexion->prepare('DELETE FROM ' . self::TABLA . ' WHERE id = :idMateria');
        $consulta->bindParam(':idMateria', $this->idMateria);
        $consulta->execute();
        $conexion = null;
    }

    // ── Buscar por ID ──────────────────────────────────────────────────────────
    public static function buscarPorId($idMateria)
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare(
            'SELECT nombre FROM ' . self::TABLA . ' WHERE id = :idMateria'
        );
        $consulta->bindParam(':idMateria', $idMateria);
        $consulta->execute();
        $registro = $consulta->fetch(PDO::FETCH_ASSOC);
        $conexion = null;

        if ($registro) {
            return new self($registro['nombre'], $idMateria);
        }
        return false;
    }

    // ── Recuperar todos ────────────────────────────────────────────────────────
    public static function recuperarTodos()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare(
            'SELECT id, nombre FROM ' . self::TABLA . ' ORDER BY nombre'
        );
        $consulta->execute();
        $registros = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $conexion  = null;
        return $registros;
    }
}
