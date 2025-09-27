<?php

require_once 'BaseModel.php';

class Estudiante extends BaseModel
{
    protected $table_name = 'estudiantes';

    public function __construct($db)
    {
        parent::__construct($db);
    }

    public function create($data)
    {
        // Validar email único
        if (!empty($data['email']) && $this->emailExists($data['email'])) {
            throw new Exception('El email ya está registrado');
        }

        $sql = "INSERT INTO {$this->table_name} (nombre, apellido, email, activo) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $data['nombre'],
            $data['apellido'],
            $data['email'] ?? null,
            $data['activo'] ?? 1
        ]);
    }

    public function update($id, $data)
    {
        // Validar email único (excluyendo el registro actual)
        if (!empty($data['email']) && $this->emailExists($data['email'], $id)) {
            throw new Exception('El email ya está registrado');
        }

        $sql = "UPDATE {$this->table_name} SET nombre = ?, apellido = ?, email = ?, activo = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $data['nombre'],
            $data['apellido'],
            $data['email'] ?? null,
            $data['activo'] ?? 1,
            $id
        ]);
    }

    public function getActivos()
    {
        $sql = "SELECT * FROM {$this->table_name} WHERE activo = 1 ORDER BY nombre, apellido";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function emailExists($email, $excludeId = null)
    {
        $sql = "SELECT id FROM {$this->table_name} WHERE email = ?";
        $params = [$email];

        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() !== false;
    }

    public function getNombreCompleto($id)
    {
        $estudiante = $this->getById($id);
        if ($estudiante) {
            return $estudiante['nombre'] . ' ' . $estudiante['apellido'];
        }
        return '';
    }
}