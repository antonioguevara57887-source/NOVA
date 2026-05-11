<?php

require_once 'Conexion.php';

class Grupo
{
    private $idGrupo;
    private $nombre;
    private $semestre;

    const TABLA = 'grupos';

    public function __construct($nombre = null, $semestre = null, $idGrupo = null)
    {
        $this->nombre   = $nombre;
        $this->semestre = $semestre;
        $this->idGrupo  = $idGrupo;
    }

    // ── Getters ────────────────────────────────────────────────────────────────
    public function getIdGrupo()  { return $this->idGrupo; }
    public function getNombre()   { return $this->nombre; }
    public function getSemestre() { return $this->semestre; }

    // ── Setters ────────────────────────────────────────────────────────────────
    public function setIdGrupo($v)  { $this->idGrupo  = $v; }
    public function setNombre($v)   { $this->nombre   = $v; }
    public function setSemestre($v) { $this->semestre = $v; }

    // ── Guardar (INSERT o UPDATE) ──────────────────────────────────────────────
    public function guardar()
    {
        $conexion = new Conexion();

        if ($this->idGrupo) {
            $consulta = $conexion->prepare(
                'UPDATE ' . self::TABLA . '
                 SET nombre = :nombre, semestre = :semestre
                 WHERE id = :idGrupo'
            );
            $consulta->bindParam(':idGrupo', $this->idGrupo);
        } else {
            $consulta = $conexion->prepare(
                'INSERT INTO ' . self::TABLA . ' (nombre, semestre)
                 VALUES (:nombre, :semestre)'
            );
        }

        $consulta->bindParam(':nombre',   $this->nombre);
        $consulta->bindParam(':semestre', $this->semestre);

        if ($consulta->execute()) {
            if (!$this->idGrupo) {
                $this->idGrupo = $conexion->lastInsertId();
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
        $consulta = $conexion->prepare('DELETE FROM ' . self::TABLA . ' WHERE id = :idGrupo');
        $consulta->bindParam(':idGrupo', $this->idGrupo);
        $consulta->execute();
        $conexion = null;
    }

    // ── Buscar por ID ──────────────────────────────────────────────────────────
    public static function buscarPorId($idGrupo)
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare(
            'SELECT nombre, semestre FROM ' . self::TABLA . ' WHERE id = :idGrupo'
        );
        $consulta->bindParam(':idGrupo', $idGrupo);
        $consulta->execute();
        $registro = $consulta->fetch(PDO::FETCH_ASSOC);
        $conexion = null;

        if ($registro) {
            return new self($registro['nombre'], $registro['semestre'], $idGrupo);
        }
        return false;
    }

    // ── Recuperar todos ────────────────────────────────────────────────────────
    public static function recuperarTodos()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare(
            'SELECT g.id, g.nombre, g.semestre, COUNT(a.id) AS total_alumnos
             FROM grupos g
             LEFT JOIN alumnos a ON a.grupo_id = g.id
             GROUP BY g.id
             ORDER BY g.semestre, g.nombre'
        );
        $consulta->execute();
        $registros = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $conexion  = null;
        return $registros;
    }
}
