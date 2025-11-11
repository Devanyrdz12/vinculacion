<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Control Escolar CBTIS 258</title>
<style>
  
  * {
    box-sizing: border-box;
  }
  body {
    margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f8fa;
    color: #17202a;
  }
  a {
    text-decoration: none;
    color: inherit;
  }

  
  header {
    background: #00264d;
    color: white;
    display: flex;
    align-items: center;
    padding: 10px 20px;
    gap: 20px;
  }
  header img {
    height: 50px;
    border-radius: 8px;
  }
  header h1 {
    font-weight: 700;
    font-size: 1.5rem;
  }

  
  nav {
    background: #0059b3;
    display: flex;
    justify-content: center;
    padding: 12px 0;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
  }
  nav ul {
    list-style: none;
    display: flex;
    gap: 30px;
    margin: 0;
    padding: 0;
  }
  nav ul li a {
    color: white;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 6px;
    transition: background-color 0.3s ease;
  }
  nav ul li a:hover,
  nav ul li a:focus {
    background-color: #003d80;
    outline: none;
  }

  
  main {
    max-width: 960px;
    margin: 40px auto;
    padding: 0 20px;
  }

  
  .card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    margin-bottom: 30px;
  }
  .card h2 {
    margin-top: 0;
    color: #00264d;
  }

  
  .btn-primary {
    background-color: #0059b3;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  .btn-primary:hover,
  .btn-primary:focus {
    background-color: #003d80;
    outline: none;
  }

  
  @media (max-width: 600px) {
    nav ul {
      flex-direction: column;
      gap: 15px;
      align-items: center;
    }
  }
</style>
</head>
<body>

<header>
  <img src="https://www.cbtis-211.com/_astro/dgeti_dark.DWkZI-X2_Z22kO0A.webp" alt="Logo CBTIS 258" />
  <h1>Control Escolar CBTIS 258</h1>
</header>

<nav aria-label="Menú principal">
  <ul>
    <li><a href="index.php" tabindex="0">Inicio</a></li>
    <li><a href="altas.php" tabindex="0">Juez</a></li>
    <li><a href="bajas.php" tabindex="0">Resultados de prototipos general</a></li>
    <li><a href="cambios.php" tabindex="0">Resultado por tipo selección de tipo de prototipo</a></li>
    <li><a href="consulta.php" tabindex="0">Resultados ganadores</a></li>
    <li><a href="reporte1.php" tabindex="0">Proyectos evaluados</a></li>
  </ul>
</nav>

<main>
  <section class="card" aria-labelledby="bienvenida">
    <h2 id="bienvenida">Bienvenido al Control Escolar</h2>
    <p>Navega entre las diferentes opciones de datos.</p>
    <button class="btn-primary" onclick="location.href='altas.php'">Registrar prototipo</button>
  </section>

</html>