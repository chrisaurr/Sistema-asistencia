<?php

require_once 'BaseModel.php';

class Asistencia extends BaseModel
{
    protected $table_name = 'asistencias';

    public function __construct($db)
    {
        parent::__construct($db);
    }

    public function registrarAsistenciaPorFecha($fecha, $asistencias)
    {
        try {
            $this->conn->beginTransaction();

            // Eliminar registros existentes para esa fecha
            $this->eliminarAsistenciaPorFecha($fecha);

            // Insertar nuevos registros
            $sql = "INSERT INTO {$this->table_name} (estudiante_id, fecha, presente, observaciones) VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);

            foreach ($asistencias as $asistencia) {
                $stmt->execute([
                    $asistencia['estudiante_id'],
                    $fecha,
                    $asistencia['presente'] ? 1 : 0,
                    $asistencia['observaciones'] ?? null
                ]);
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function eliminarAsistenciaPorFecha($fecha)
    {
        $sql = "DELETE FROM {$this->table_name} WHERE fecha = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$fecha]);
    }

    public function getAsistenciaPorFecha($fecha)
    {
        $sql = "SELECT a.*, e.nombre, e.apellido
                FROM {$this->table_name} a
                JOIN estudiantes e ON a.estudiante_id = e.id
                WHERE a.fecha = ?
                ORDER BY e.nombre, e.apellido";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$fecha]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getReporteAsistencia($fechaInicio, $fechaFin)
    {
        $sql = "SELECT
                    e.id,
                    e.nombre,
                    e.apellido,
                    COUNT(a.id) as total_registros,
                    SUM(CASE WHEN a.presente = 1 THEN 1 ELSE 0 END) as asistencias,
                    SUM(CASE WHEN a.presente = 0 THEN 1 ELSE 0 END) as faltas,
                    ROUND(
                        (SUM(CASE WHEN a.presente = 1 THEN 1 ELSE 0 END) * 100.0 /
                         NULLIF(COUNT(a.id), 0)), 2
                    ) as porcentaje_asistencia
                FROM estudiantes e
                LEFT JOIN {$this->table_name} a ON e.id = a.estudiante_id
                    AND a.fecha BETWEEN ? AND ?
                WHERE e.activo = 1
                GROUP BY e.id, e.nombre, e.apellido
                ORDER BY e.nombre, e.apellido";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$fechaInicio, $fechaFin]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDetalleAsistencia($estudianteId, $fechaInicio, $fechaFin)
    {
        $sql = "SELECT fecha, presente, observaciones
                FROM {$this->table_name}
                WHERE estudiante_id = ? AND fecha BETWEEN ? AND ?
                ORDER BY fecha";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$estudianteId, $fechaInicio, $fechaFin]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFechasConAsistencia()
    {
        $sql = "SELECT DISTINCT fecha FROM {$this->table_name} ORDER BY fecha DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function existeAsistenciaFecha($fecha)
    {
        $sql = "SELECT COUNT(*) FROM {$this->table_name} WHERE fecha = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$fecha]);
        return $stmt->fetchColumn() > 0;
    }
}