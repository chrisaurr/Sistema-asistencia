<?php

require_once 'models/Estudiante.php';
require_once 'models/Asistencia.php';

class EstudiantesController
{
    private $estudianteModel;
    private $asistenciaModel;

    public function __construct($db)
    {
        $this->estudianteModel = new Estudiante($db);
        $this->asistenciaModel = new Asistencia($db);
    }

    public function index()
    {
        $estudiantes = $this->estudianteModel->getAll();
        require 'views/estudiantes/index.php';
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'nombre' => $_POST['nombre'],
                    'apellido' => $_POST['apellido'],
                    'email' => $_POST['email'] ?? null,
                ];

                if ($this->estudianteModel->create($data)) {
                    header('Location: index.php?success=1');
                    exit;
                } else {
                    $error = 'Error al crear el estudiante';
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require 'views/estudiantes/create.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'nombre' => $_POST['nombre'],
                    'apellido' => $_POST['apellido'],
                    'email' => $_POST['email'] ?? null,
                ];

                if ($this->estudianteModel->update($id, $data)) {
                    header('Location: index.php?success=2');
                    exit;
                } else {
                    $error = 'Error al actualizar el estudiante';
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        $estudiante = $this->estudianteModel->getById($id);
        if (!$estudiante) {
            header('Location: index.php');
            exit;
        }

        require 'views/estudiantes/edit.php';
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id && $this->estudianteModel->delete($id)) {
            header('Location: index.php?success=3');
        } else {
            header('Location: index.php?error=1');
        }
        exit;
    }

    public function asistencia()
    {
        $fecha = $_GET['fecha'] ?? date('Y-m-d');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $fechaPost = $_POST['fecha'];
                $asistencias = [];

                foreach ($_POST['estudiantes'] as $estudianteId => $data) {
                    $asistencias[] = [
                        'estudiante_id' => $estudianteId,
                        'presente' => isset($data['presente']),
                        'observaciones' => $data['observaciones'] ?? null
                    ];
                }

                if ($this->asistenciaModel->registrarAsistenciaPorFecha($fechaPost, $asistencias)) {
                    header("Location: index.php?action=asistencia&fecha=$fechaPost&success=1");
                    exit;
                } else {
                    $error = 'Error al registrar la asistencia';
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        $estudiantes = $this->estudianteModel->getActivos();
        $asistenciaExistente = $this->asistenciaModel->getAsistenciaPorFecha($fecha);

        // Convertir asistencia existente a array asociativo por estudiante_id
        $asistenciaMap = [];
        foreach ($asistenciaExistente as $asist) {
            $asistenciaMap[$asist['estudiante_id']] = $asist;
        }

        require 'views/estudiantes/asistencia.php';
    }

    public function reportes()
    {
        $fechaInicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
        $fechaFin = $_GET['fecha_fin'] ?? date('Y-m-d');

        $reporte = $this->asistenciaModel->getReporteAsistencia($fechaInicio, $fechaFin);
        $fechasConAsistencia = $this->asistenciaModel->getFechasConAsistencia();

        require 'views/estudiantes/reportes.php';
    }
}