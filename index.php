<?php
// index.php
require_once 'config/database.php';

// Obtener parámetros de la URL
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// Conectar a la base de datos
$database = new Database();
$db = $database->getConnection();

// Función helper para redireccionar
function redirect($url) {
    header("Location: $url");
    exit();
}

// Función helper para mostrar mensajes
function showMessage($message, $type = 'success') {
    return "<div class='alert alert-$type'>$message</div>";
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Asistencia</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .nav { background: #333; padding: 1rem; margin-bottom: 2rem; }
        .nav a { color: white; text-decoration: none; margin-right: 20px; }
        .nav a:hover { text-decoration: underline; }
        .btn { padding: 8px 16px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 5px; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-warning { background: #ffc107; color: black; }
        .table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .table th, .table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .table th { background: #f2f2f2; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <nav class="nav">
            <a href="index.php">Estudiantes</a>
            <a href="index.php?action=asistencia">Registrar Asistencia</a>
            <a href="index.php?action=reportes">Reportes</a>
        </nav>

        <?php
        // Enrutamiento directo a estudiantes
        require_once 'controllers/EstudiantesController.php';
        $controller = new EstudiantesController($db);

        switch($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'delete':
                $controller->delete();
                break;
            case 'asistencia':
                $controller->asistencia();
                break;
            case 'reportes':
                $controller->reportes();
                break;
            default:
                $controller->index();
        }
        ?>
    </div>
</body>
</html>