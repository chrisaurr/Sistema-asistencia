<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Asistencia</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 15px;
        }
        .nav-links {
            margin-bottom: 20px;
        }
        .nav-links a {
            margin-right: 15px;
            text-decoration: none;
            color: #007bff;
            padding: 8px 15px;
            border: 1px solid #007bff;
            border-radius: 4px;
            transition: all 0.3s;
        }
        .nav-links a:hover {
            background-color: #007bff;
            color: white;
        }
        .date-selector {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #e0e0e0;
        }
        .date-selector label {
            font-weight: bold;
            margin-right: 10px;
            color: #333;
        }
        .date-selector input[type="date"] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-right: 10px;
        }
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
            transition: all 0.3s;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        .btn-success:hover {
            background-color: #218838;
        }
        .estudiantes-grid {
            display: grid;
            gap: 15px;
        }
        .estudiante-card {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            background-color: #f9f9f9;
            transition: all 0.3s;
        }
        .estudiante-card:hover {
            background-color: #f0f0f0;
            border-color: #007bff;
        }
        .estudiante-header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .estudiante-nombre {
            font-weight: bold;
            font-size: 16px;
            color: #333;
            margin-left: 10px;
        }
        .presente-checkbox {
            transform: scale(1.2);
            margin-right: 8px;
        }
        .observaciones {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            resize: vertical;
            min-height: 60px;
            box-sizing: border-box;
        }
        .observaciones-label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #666;
        }
        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .form-actions {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            text-align: center;
        }
        .no-estudiantes {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        .presente-label {
            color: #28a745;
            font-weight: bold;
        }
        .ausente-label {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registro de Asistencia</h1>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                Asistencia registrada exitosamente para el día <?php echo htmlspecialchars($fecha); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Selector de fecha -->
        <div class="date-selector">
            <label for="fecha">Seleccionar fecha:</label>
            <input type="date" id="fecha" value="<?php echo htmlspecialchars($fecha); ?>"
                   onchange="window.location.href='index.php?action=asistencia&fecha=' + this.value">
            <span style="margin-left: 15px; color: #666;">
                Fecha actual: <?php echo date('d/m/Y', strtotime($fecha)); ?>
            </span>
        </div>

        <?php if (empty($estudiantes)): ?>
            <div class="no-estudiantes">
                <p>No hay estudiantes activos registrados.</p>
                <a href="index.php?action=create" class="btn btn-primary">Agregar Estudiante</a>
            </div>
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="fecha" value="<?php echo htmlspecialchars($fecha); ?>">

                <div class="estudiantes-grid">
                    <?php foreach ($estudiantes as $estudiante): ?>
                        <?php
                        $asistenciaActual = $asistenciaMap[$estudiante['id']] ?? null;
                        $presente = $asistenciaActual ? $asistenciaActual['presente'] : false;
                        $observaciones = $asistenciaActual ? $asistenciaActual['observaciones'] : '';
                        ?>
                        <div class="estudiante-card">
                            <div class="estudiante-header">
                                <input type="checkbox"
                                       name="estudiantes[<?php echo $estudiante['id']; ?>][presente]"
                                       value="1"
                                       class="presente-checkbox"
                                       id="presente_<?php echo $estudiante['id']; ?>"
                                       <?php echo $presente ? 'checked' : ''; ?>>
                                <label for="presente_<?php echo $estudiante['id']; ?>" class="estudiante-nombre">
                                    <?php echo htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellido']); ?>
                                </label>
                                <span style="margin-left: auto; font-size: 14px;"
                                      class="<?php echo $presente ? 'presente-label' : 'ausente-label'; ?>">
                                    <?php echo $presente ? 'Presente' : 'Ausente'; ?>
                                </span>
                            </div>

                            <div>
                                <label class="observaciones-label">Observaciones:</label>
                                <textarea name="estudiantes[<?php echo $estudiante['id']; ?>][observaciones]"
                                          class="observaciones"
                                          placeholder="Agregar observaciones (opcional)..."><?php echo htmlspecialchars($observaciones); ?></textarea>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Guardar Asistencia</button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <script>
        // Actualizar etiquetas de presente/ausente cuando cambie el checkbox
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.presente-checkbox');
            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    const card = this.closest('.estudiante-card');
                    const label = card.querySelector('.presente-label, .ausente-label');

                    if (this.checked) {
                        label.textContent = 'Presente';
                        label.className = 'presente-label';
                    } else {
                        label.textContent = 'Ausente';
                        label.className = 'ausente-label';
                    }
                });
            });
        });
    </script>
</body>
</html>