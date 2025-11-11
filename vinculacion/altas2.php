<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Insertar base de datos</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #00264d, #0059b3);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .mensaje {
            padding: 40px 60px;
            margin: 40px;
            background-color: #ffffff;
            border-radius: 20px;
            color: #003366;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.3);
            animation: fadeIn 0.8s ease-in-out;
            text-align: center;
            max-width: 500px;
        }

        .mensaje img {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
            border-radius: 70%;
            object-fit: cover;
        }

        .btn-container {
            display: flex;
            justify-content: center;
            margin-top: 60px; 
            width: 100%;
        }

        

        .btn-menu {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 28px;
            background-color: #0059b3;
            color: white;
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            border: 2px solid #003d80;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
            transition: background 0.2s, box-shadow 0.2s;
            cursor: pointer;
            max-width: 220px;
        }

        .btn-menu:hover {
            background: #003d80;
            box-shadow: 0 6px 20px rgba(0,0,0,0.18);
            color: #fff;
        }

        .icono-btn {
            width: 28px;
            height: 28px;
            object-fit: contain;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

<?php
// 🔹 Conexión a la base de datos
$conn = new mysqli("localhost", "root", "", "vinculacion");

// Verificar conexión
if ($conn->connect_error) {
    die("<p style='color:red;'>❌ Error en la conexión: " . $conn->connect_error . "</p>");
}

// 🔹 Obtener datos enviados desde el formulario (altas.php)
$id_juez = $_POST['id_juez'] ?? '';
$nombre_juez = $_POST['nombre_juez'] ?? '';
$id_proyecto = $_POST['id_proyecto'] ?? '';
$nombre_proyecto = $_POST['nombre_proyecto'] ?? '';
$puntaje = $_POST['puntaje'] ?? '';

// 🔹 Validar que todos los campos estén completos
if ($id_juez && $nombre_juez && $id_proyecto && $nombre_proyecto && $puntaje) {

    // Insertar juez si no existe
    $buscarJuez = $conn->query("SELECT id_juez FROM jueces WHERE id_juez = '$id_juez'");
    if ($buscarJuez->num_rows == 0) {
        $conn->query("INSERT INTO jueces (id_juez, nombre) VALUES ('$id_juez', '$nombre_juez')");
    }

    // Insertar proyecto si no existe
    $buscarProyecto = $conn->query("SELECT id_proyecto FROM proyectos WHERE id_proyecto = '$id_proyecto'");
    if ($buscarProyecto->num_rows == 0) {
        $conn->query("INSERT INTO proyectos (id_proyecto, nombre_proyecto, integrantes, id_tipo)
                      VALUES ('$id_proyecto', '$nombre_proyecto', 'Desconocido', 1)");
    }

    // Insertar evaluación
    $conn->query("INSERT INTO evaluaciones (id_juez, id_proyecto, puntaje)
                  VALUES ('$id_juez', '$id_proyecto', '$puntaje')");

    echo "
    <div class='mensaje'>
        <img src='https://cdn-icons-png.flaticon.com/512/845/845646.png' alt='Éxito'>
        <h2>✅ Registro Exitoso</h2>
        <p>La evaluación fue registrada correctamente en la base de datos.</p>
    </div>";
} else {
    echo "
    <div class='mensaje'>
        <img src='https://cdn-icons-png.flaticon.com/512/463/463612.png' alt='Error'>
        <h2>⚠️ Error en el registro</h2>
        <p>Por favor, completa todos los campos antes de enviar.</p>
    </div>";
}

$conn->close();
?>

    <div class="btn-container">
        <a href="altas.php" class="btn-menu">
            <img src="https://cdn-icons-png.flaticon.com/512/992/992651.png" alt="Icono volver" class="icono-btn">
            Registrar otra evaluación
        </a>
        <a href="index.php" class="btn-menu">
            <img src="https://cdn-icons-png.flaticon.com/512/846/846551.png" alt="Icono menú" class="icono-btn">
            Volver al menú
        </a>
    </div>
</body>
</html>