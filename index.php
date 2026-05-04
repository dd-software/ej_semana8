<?php
// ============================================================
// EJERCICIO 1 (GUÍADO) - Listar Estudiantes desde MySQL
// TINF1113 - Conexión BD con PHP
// ============================================================

// --- CONFIGURACIÓN DE LA BD ---
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "universidad";

// --- CONEXIÓN A MySQL ---
$conn = new mysqli($host, $user, $pass, $dbname);

// --- VERIFICAR CONEXIÓN ---
if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Error de conexión: " . $conn->connect_error . "</div>");
}

// --- CONSULTA SQL ---
$sql = "SELECT id, nombre, email, carrera, edad, created_at 
        FROM estudiantes 
        ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Estudiantes - Universidad</title>
    <!-- Bootstrap 5.4 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.4.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col">
                <h1 class="display-5">🎓 Lista de Estudiantes</h1>
                <p class="text-muted">Datos obtenidos desde la base de datos <strong>universidad</strong> 
                   vía conexión PHP + MySQL.</p>
            </div>
        </div>

        <?php if ($result && $result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Carrera</th>
                        <th>Edad</th>
                        <th>Registrado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><span class="badge bg-info"><?= htmlspecialchars($row['carrera']) ?></span></td>
                        <td><?= $row['edad'] ?> años</td>
                        <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <p class="text-muted">Total de estudiantes: <strong><?= $result->num_rows ?></strong></p>
        <?php else: ?>
        <div class="alert alert-warning">
            No hay estudiantes registrados en la base de datos.
            Ejecuta primero el script <code>sql_setup.sql</code> en phpMyAdmin.
        </div>
        <?php endif; ?>

        <div class="mt-4 p-3 bg-light rounded">
            <h5>🔍 Explicación del código</h5>
            <ol>
                <li><strong>Conexión:</strong> <code>new mysqli($host, $user, $pass, $dbname)</code></li>
                <li><strong>Verificación:</strong> <code>$conn->connect_error</code> detecta errores</li>
                <li><strong>Consulta:</strong> <code>$conn->query($sql)</code> ejecuta SELECT</li>
                <li><strong>Recorrer:</strong> <code>fetch_assoc()</code> obtiene cada fila como array asociativo</li>
                <li><strong>Seguridad:</strong> <code>htmlspecialchars()</code> evita XSS al mostrar datos</li>
            </ol>
        </div>

        <div class="mt-3 mb-5">
            <a href="index.php" class="btn btn-primary">⟳ Actualizar</a>
        </div>
    </div>
</body>
</html>
<?php
// --- CERRAR CONEXIÓN ---
$conn->close();
?>
