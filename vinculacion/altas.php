<?php
$conn = mysqli_connect('localhost', 'root', '', 'vinculacion') 
    or die("❌ Error al conectar con la base de datos: " . mysqli_connect_error());

    $mensaje = ""; // mensaje de validación


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener y limpiar datos
    $id_juez = trim($_POST['id_juez']);
    $nombre_juez = trim($_POST['nombre_juez']);
    $id_proyecto = trim($_POST['id_proyecto']);
    $nombre_proyecto = trim($_POST['nombre_proyecto']);
    $puntaje = trim($_POST['puntaje']);

    $errores = [];

    // Validaciones del servidor
    if ($id_juez === "" || $nombre_juez === "" || $id_proyecto === "" || $nombre_proyecto === "" || $puntaje === "") {
        $errores[] = "⚠️ Todos los campos son obligatorios.";
    }

    // ID del juez: solo números y máximo 4 dígitos
    if (!preg_match('/^[0-9]{1,4}$/', $id_juez)) {
        $errores[] = "El ID del juez debe contener solo números (máximo 4 dígitos).";
    }

    // Nombre del juez: solo letras y espacios
    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $nombre_juez)) {
        $errores[] = "El nombre del juez solo debe contener letras y espacios.";
    }

    // ID del proyecto: letras y números (hasta 5 caracteres)
    if (!preg_match('/^[a-zA-Z0-9]{1,5}$/', $id_proyecto)) {
        $errores[] = "El ID del proyecto debe contener solo letras y/o números (máximo 5 caracteres).";
    }

    // Nombre del proyecto: libre, pero no vacío
    if (strlen(trim($nombre_proyecto)) == 0) {
        $errores[] = "El nombre del proyecto no puede estar vacío.";
    }

    // Puntaje: número entre 0 y 100
    if (!preg_match('/^[0-9]+(\.[0-9]+)?$/', $puntaje) || $puntaje < 0 || $puntaje > 100) {
        $errores[] = "El puntaje debe ser un número entre 0 y 100 (puede tener decimales).";
    }

    // Si no hay errores, insertar en BD
    if (empty($errores)) {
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

        $mensaje = "<p style='color:green;'>✅ Evaluación registrada correctamente.</p>";
    } else {
        $mensaje = "<ul style='color:red;'>";
        foreach ($errores as $error) {
            $mensaje .= "<li>$error</li>";
        }
        $mensaje .= "</ul>";
    }
}
?>

<script>
// Validación del lado del cliente
function validarFormulario() {
  const idJuez = document.getElementById("id_juez").value.trim();
  const nombreJuez = document.getElementById("nombre_juez").value.trim();
  const idProyecto = document.getElementById("id_proyecto").value.trim();
  const nombreProyecto = document.getElementById("nombre_proyecto").value.trim();
  const puntaje = document.getElementById("puntaje").value.trim();

  const soloNumeros = /^[0-9]{1,4}$/;
  const soloLetras = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/;
  const letrasNumeros = /^[a-zA-Z0-9]{1,5}$/;
  const numeroDecimal = /^[0-9]+(\.[0-9]+)?$/;

  if (!idJuez || !nombreJuez || !idProyecto || !nombreProyecto || !puntaje) {
    alert("⚠️ Debes llenar todos los campos.");
    return false;
  }

  if (!soloNumeros.test(idJuez)) {
    alert("El ID del juez debe tener solo números (máximo 4 dígitos).");
    return false;
  }

  if (!soloLetras.test(nombreJuez)) {
    alert("El nombre del juez solo puede contener letras y espacios.");
    return false;
  }

  if (!letrasNumeros.test(idProyecto)) {
    alert("El ID del proyecto debe tener solo letras y/o números (máximo 5 caracteres).");
    return false;
  }

  if (nombreProyecto.trim().length === 0) {
    alert("El nombre del proyecto no puede estar vacío.");
    return false;
  }

  if (!numeroDecimal.test(puntaje) || puntaje < 0 || puntaje > 100) {
    alert("El puntaje debe ser un número entre 0 y 100.");
    return false;
  }

  return true;
}
</script>



<body>
<div class="container">
  <h2>Evaluación del Juez</h2>

  <form action="altas2.php" method="post" onsubmit="return validarFormulario()" novalidate>
    <div class="form-group">
      <label for="id_juez">ID del Juez:</label>
      <input type="number" id="id_juez" name="id_juez" required min="1" max="9999" maxlength="4" placeholder="Ej. 1023">
    </div>

    <div class="form-group">
      <label for="nombre_juez">Nombre completo (Juez):</label>
      <input type="text" id="nombre_juez" name="nombre_juez" required placeholder="Ej. María López García">
    </div>

    <div class="form-group">
      <label for="id_proyecto">ID del Proyecto:</label>
      <input type="text" id="id_proyecto" name="id_proyecto" required maxlength="5" placeholder="Ej. P1234">
    </div>

    <div class="form-group">
      <label for="nombre_proyecto">Nombre del Proyecto:</label>
      <input type="text" id="nombre_proyecto" name="nombre_proyecto" required placeholder="Ej. Sistema de Riego Inteligente">
    </div>

    <div class="form-group">
      <label for="puntaje">Puntaje (0–100):</label>
      <input type="number" id="puntaje" name="puntaje" required min="0" max="100" step="0.01" placeholder="Ej. 89.5">
    </div>

    <div class="buttons">
      <input type="submit" value="Registrar Evaluación" class="btn-submit">
    </div>
  </form>

  <?= $mensaje; ?>
</div>
</body>
</html>



<center><a href="index.php" class="btn-menu">
  <img src="https://cdn-icons-png.flaticon.com/512/846/846551.png" alt="Icono menú" class="icono-btn">
  Volver al menú
</a></center>
</body>
</html>
</body>
</html>
    <style>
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
            margin: 30px 0;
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

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #00264d, #0059b3);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: rgb(0, 0, 0);
        }

        .title {
            text-align: center;
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 30px;
            color: white;
            letter-spacing: 2px;
            text-shadow: 1px 1px 2px #00000066;
        }

        .container {
            background-color: #ffffff;
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            color: #003366;
            animation: fadeIn 1s ease-in-out;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #0059b3;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="tel"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #0073e6;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #005bb5;
            box-shadow: 0 0 5px #99ccff;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .buttons button,
        .buttons input[type="submit"] {
            flex: 1;
            padding: 12px;
            margin: 0 5px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            color: #fff;
            transition: background 0.3s;
        }

        .btn-reset {
            background-color: #666666;
        }

        .btn-reset:hover {
            background-color: #444444;
        }

        .btn-submit {
            background-color: #0059b3;
        }

        .btn-submit:hover {
            background-color: #003d80;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
                margin: 20px;
            }

            .buttons {
                flex-direction: column;
            }

            .buttons button,
            .buttons input[type="submit"] {
                margin: 5px 0;
            }
        }
    </style>