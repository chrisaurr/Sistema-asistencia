<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de Asistencia</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1000px;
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
        .filters {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #e0e0e0;
        }
        .filters h3 {
            margin-top: 0;
            color: #333;
        }
        .filter-row {
            display: flex;
            gap: 15px;
            align-items: end;
            flex-wrap: wrap;
        }
        .filter-group {
            display: flex;
            flex-direction: column;
        }
        .filter-group label {
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }
        .filter-group input[type="date"] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .porcentaje {
            font-weight: bold;
            padding: 4px 8px;
            border-radius: 4px;
            color: white;
        }
        .porcentaje-alto {
            background-color: #28a745;
        }
        .porcentaje-medio {
            background-color: #ffc107;
            color: #212529;
        }
        .porcentaje-bajo {
            background-color: #dc3545;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        .date-range {
            color: #666;
            font-style: italic;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Reportes de Asistencia</h1>

        <!-- Filtros -->
        <div class="filters">
            <h3>Filtros de Reporte</h3>
            <form method="GET">
                <input type="hidden" name="action" value="reportes">

                <div class="filter-row">
                    <div class="filter-group">
                        <label for="fecha_inicio">Fecha Inicio:</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio"
                               value="<?php echo htmlspecialchars($fechaInicio); ?>">
                    </div>

                    <div class="filter-group">
                        <label for="fecha_fin">Fecha Fin:</label>
                        <input type="date" id="fecha_fin" name="fecha_fin"
                               value="<?php echo htmlspecialchars($fechaFin); ?>">
                    </div>

                    <button type="submit" class="btn btn-primary">Generar reporte</button>
                </div>
            </form>
        </div>

        <?php if (!empty($reporte)): ?>
            <div class="date-range">
                Reporte de asistencia del <?php echo date('d/m/Y', strtotime($fechaInicio)); ?>
                al <?php echo date('d/m/Y', strtotime($fechaFin)); ?>
            </div>

            <!-- Tabla de reporte -->
            <table>
                <thead>
                    <tr>
                        <th>Estudiante</th>
                        <th>Total Días</th>
                        <th>Asistencias</th>
                        <th>Faltas</th>
                        <th>% Asistencia</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reporte as $fila): ?>
                        <?php
                        $porcentaje = $fila['porcentaje_asistencia'] ?? 0;
                        $claseColor = '';
                        if ($porcentaje >= 80) {
                            $claseColor = 'porcentaje-alto';
                        } elseif ($porcentaje >= 60) {
                            $claseColor = 'porcentaje-medio';
                        } else {
                            $claseColor = 'porcentaje-bajo';
                        }
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($fila['nombre'] . ' ' . $fila['apellido']); ?></td>
                            <td><?php echo $fila['total_registros'] ?? 0; ?></td>
                            <td><?php echo $fila['asistencias'] ?? 0; ?></td>
                            <td><?php echo $fila['faltas'] ?? 0; ?></td>
                            <td>
                                <span class="porcentaje <?php echo $claseColor; ?>">
                                    <?php echo $porcentaje; ?>%
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>
            <div class="no-data">
                <p>No hay datos de asistencia para el rango de fechas seleccionado.</p>
                <a href="index.php?action=asistencia" class="btn btn-primary">Registrar asistencia</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>