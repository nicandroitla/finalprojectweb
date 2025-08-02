<?php
require_once './includes/db.php';
try {
    $stmt = $pdo->query("SELECT id_autor, nombre, ciudad, pais FROM autores");
    $autores = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $autores = [];
}

$contadorAutores = $pdo->query("SELECT COUNT(*) FROM autores")->fetchColumn();
$contadorLibros = $pdo->query("SELECT COUNT(*) FROM titulos")->fetchColumn();
$tablaContactoExiste = $pdo->query("SHOW TABLES LIKE 'contacto'")->rowCount() > 0;
$contadorContactos = $tablaContactoExiste ? $pdo->query("SELECT COUNT(*) FROM contacto")->fetchColumn() : 0;

try {
    $stmtLibros = $pdo->query("SELECT titulo, tipo, precio, total_ventas, fecha_pub FROM titulos");
    $libros = $stmtLibros->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $libros = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $asunto = $_POST['asunto'];
    $comentario = $_POST['comentario'];

    try {
        $sql = "INSERT INTO contacto (fecha, correo, nombre, asunto, comentario)
                VALUES (NOW(), :correo, :nombre, :asunto, :comentario)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':correo' => $correo,
            ':nombre' => $nombre,
            ':asunto' => $asunto,
            ':comentario' => $comentario
        ]);
        $exito = true;
    } catch (PDOException $e) {
        $exito = false;
        $errorMensaje = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Librería Online</title>
  <link rel="stylesheet" href="style/estilos.css"> 
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="js/scripts.js" defer></script>
</head>
<body>
  <header>
    <div class="cabecera">
      <h1>Librería Online</h1>
      <nav class="navbar">
        <div class="menu-toggle" id="mobile-menu">
          <span class="bar"></span>
          <span class="bar"></span>
          <span class="bar"></span>
        </div>
        
        <ul class="nav-list" id="nav-list">
          <li><a href="#inicio">Inicio</a></li>
          <li><a href="#authors">Autores</a></li>
          <li><a href="#books">Libros</a></li>
          <li><a href="#contact">Contacto</a></li>
        </ul>
      </nav>
      <hr>
    </div>
  </header>

  <main class="container">
    <div class="inicio">
      <h1 id="inicio" class="page-title">Bienvenido a Librería Online de Nicandro</h1>
      <p>Explora autores, libros y contáctanos fácilmente. ¡Gracias por visitarnos!</p>
    </div>
    <div id="authors">
      <h1 class="page-title">Autores Disponibles</h1>
      <?php if (count($autores) > 0): ?>
        <div class="author-grid">
          <?php foreach ($autores as $autor): ?>
            <div class="author-card">
              <div class="author-header">
                <div class="author-icon">👤</div>
                <h2 class="author-name"><?= htmlspecialchars($autor['nombre']) ?></h2>
              </div>
              <div class="author-info">
                <p><strong>Ciudad:</strong> <?= htmlspecialchars($autor['ciudad']) ?></p>
                <p><strong>País:</strong> <?= htmlspecialchars($autor['pais']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p>No hay autores registrados.</p>
      <?php endif; ?>
    </div>
    <h2 id="books" class="page-title">📚 Libros Disponibles</h2>
    <?php if (count($libros) > 0): ?>
      <div class="libros-list">
        <?php foreach ($libros as $libro): ?>
          <div class="libro-card">
            <div class="libro-header">
              <h3><?= htmlspecialchars($libro['titulo']) ?></h3>
            </div>
            <div class="libro-body">
              <p><strong>Tipo:</strong> <span class="tag"><?= htmlspecialchars($libro['tipo']) ?></span></p>
              <p><strong>Precio:</strong> $<?= number_format($libro['precio'], 2) ?></p>
              <p><strong>Total Ventas:</strong> <?= number_format($libro['total_ventas']) ?></p>
              <p><strong>Fecha de Publicación:</strong> <?= date("d/m/Y", strtotime($libro['fecha_pub'])) ?></p>
            </div>
            <div class="libro-footer">
              <button class="btn-ver">Ver más</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p>No se encontraron libros registrados.</p>
    <?php endif; ?>
    
    <div id="contact" class="contact-container">
      <form class="contact-form" action="index.php" method="POST">
        <h2><i class="fa fa-paper-plane"></i> Envíanos un Mensaje</h2>
        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre completo" required>
        <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
        <input type="text" id="asunto" name="asunto" placeholder="¿En qué podemos ayudarte?" required>
        <textarea id="comentario" name="comentario" placeholder="Escribe tu mensaje aquí..." required></textarea>
        <button type="submit"><i class="fa fa-paper-plane"></i> Enviar Mensaje</button>
      </form>
    </div>
  </main>
  
  <footer class="site-footer">
      <div class="footer-content">
          <p>&#169; <?php echo date("Y"); ?> Librería Online - Todos los derechos reservados</p>
          <p>Creado por Nicandro</p>
      </div>
      <div class="footer-links">
          <a href="#">Política de privacidad</a> | 
          <a href="#">Términos y condiciones</a> |
          <a href="contact.php">Contáctanos</a>
      </div>
  </footer>

  <script>
    function mostrarContador(tipo, cantidad) {
        Swal.fire({
            title: `📊 Total de ${tipo}`,
            text: `Hay ${cantidad} ${tipo.toLowerCase()} registrados.`,
            icon: 'info',
            confirmButtonText: 'Cerrar'
        });
    }

    const mobileMenuButton = document.getElementById("mobile-menu");
    const navList = document.getElementById("nav-list");

    mobileMenuButton.addEventListener("click", () => {
        navList.classList.toggle("active");
    });

    document.addEventListener("DOMContentLoaded", () => {
      <?php if (isset($exito) && $exito): ?>
        Swal.fire({
          icon: 'success',
          title: '¡Mensaje enviado!',
          text: 'Gracias por contactarnos.',
          confirmButtonText: 'Aceptar'
        });
      <?php elseif (isset($exito) && !$exito): ?>
        Swal.fire({
          icon: 'error',
          title: 'Ocurrió un error',
          text: 'No se pudo enviar el mensaje. Inténtalo más tarde.',
          footer: '<?php echo addslashes($errorMensaje); ?>',
          confirmButtonText: 'Volver'
        });
      <?php endif; ?>
    });
  </script>
</body>
</html>
