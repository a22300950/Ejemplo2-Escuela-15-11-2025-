<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "escuela";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Conexión fallida: " . $conn->connect_error . "</div>");
}

// Incluir Bootstrap siempre que se muestre HTML
echo '
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Resultados</title>
</head>
<body class="bg-light">
<div class="container mt-4">
';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion = $_POST['accion'];
    $id = $_POST['id'] ?? null;
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $curso = $_POST['curso'];

    echo '<div class="card shadow p-4">';
    echo '<h2 class="mb-3">Resultado de operación</h2>';

    switch ($accion) {

        case 'insertar':
            $stmt = $conn->prepare("INSERT INTO alumnos (nombre, edad, curso) VALUES (?, ?, ?)");
            $stmt->bind_param("sis", $nombre, $edad, $curso);
            $stmt->execute();
            echo "<div class='alert alert-success'>Alumno insertado correctamente</div>";
            break;

        case 'actualizar':
            if ($id) {
                $stmt = $conn->prepare("UPDATE alumnos SET nombre = ?, edad = ?, curso = ? WHERE id = ?");
                $stmt->bind_param("sisi", $nombre, $edad, $curso, $id);
                $stmt->execute();
                echo "<div class='alert alert-warning'>Alumno actualizado correctamente</div>";
            } else {
                echo "<div class='alert alert-danger'>ID requerido para actualizar</div>";
            }
            break;

        case 'borrar':
            if ($id) {
                $stmt = $conn->prepare("DELETE FROM alumnos WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                echo "<div class='alert alert-danger'>Alumno borrado correctamente</div>";
            } else {
                echo "<div class='alert alert-danger'>ID requerido para borrar</div>";
            }
            break;
    }

    echo '<a href="../index.html" class="btn btn-primary mt-3">Volver</a>';
    echo '</div>';  // card
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $result = $conn->query("SELECT * FROM alumnos");

    echo '<div class="card shadow p-4">';
    echo '<h2 class="mb-3">Lista de Alumnos</h2>';

    if ($result->num_rows > 0) {
        echo '
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Curso</th>
                </tr>
            </thead>
            <tbody>
        ';

        while ($row = $result->fetch_assoc()) {
            echo "
            <tr>
                <td>{$row['id']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['edad']}</td>
                <td>{$row['curso']}</td>
            </tr>
            ";
        }

        echo '</tbody></table>';
    } else {
        echo "<div class='alert alert-info'>No hay alumnos registrados.</div>";
    }

    echo "<a href='../index.html' class='btn btn-secondary mt-3'>Volver</a>";
    echo "</div>"; // card
}

$conn->close();

echo "</div></body></html>";
?>
