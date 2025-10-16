<?php
session_start();
require 'conexion.php';
if (!isset($_SESSION['id_usuario'])) {
    header("Location: WOLFGANG.php");
    exit;
}
$id_usuario = (int) $_SESSION['id_usuario'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favoritos - WOLFGANG</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Epunda+Sans:ital,wght@0,300..900;1,300..900&family=Epunda+Slab:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <header>
        <div class="contenedor">
            <h2 class="logotipo">WOLFGANG</h2>

            <!-- Barra de búsqueda CORREGIDA -->
            <form action="buscar.php" method="GET" class="barra-busqueda">
                <input type="text" name="q" placeholder="Buscar películas o libros..." required>
                <button type="submit"><i class="fa-solid fa-search"></i></button>
            </form>
            
            <nav>
                <!-- ENLACES CORREGIDOS -->
                <a href="WOLFGANG.php">INICIO</a>
                <a href="WOLFGANG.php">PELICULAS</a>
                <a href="WOLFGANG.php">LIBROS</a>
                <a class="activo" href="http://localhost/wolfgang/favoritos.php">FAVORITOS</a>
                <a href="WOLFGANG.php">PERFIL</a>
                
                <?php if (isset($_SESSION['id_usuario'])): ?>
                    <span style="color:white; margin-right:15px;">
                        👋 Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?>
                    </span>
                    <a href="logout.php" class="boton" style="background:#e50914;">
                        <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                    </a>
                <?php else: ?>
                    <button onclick="abrirModal('registerModal')" class="boton" style="background:#e50914;">
                        <i class="fa-solid fa-user"></i> Registrarse
                    </button>
                    <button onclick="abrirModal('loginModal')" class="boton" style="background:#e50914;">
                        <i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión
                    </button>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <div class="peliculas-contenedor">
            <div class="contenedor-titulo-controles">
                <h3>Mis favoritos</h3>
                <div class="indicadores"></div>
            </div>

            <div class="contenedor-principal">
                <button role="button" id="flecha-izquierda" class="flecha-izquierda">
                    <i class="fa-solid fa-angle-left"></i>
                </button> 

                <div class="contenedor-carrusel">
                    <div class="carrusel">
                        <?php
                        // Consultar favoritos del usuario
                        $sql = "SELECT c.* 
                                FROM contenido c
                                INNER JOIN favoritos f ON c.id_contenido = f.id_contenido
                                WHERE f.id_usuario = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $id_usuario);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '
                                <div class="pelicula">
                                    <img src="'.htmlspecialchars($row['imagen']).'" alt="'.htmlspecialchars($row['titulo']).'">
                                    <div class="overlay">
                                        <h3>'.htmlspecialchars($row['titulo']).'</h3>
                                        <p>'.htmlspecialchars($row['descripcion']).'</p>
                                        <div class="buttons">
                                            <button onclick="abrirVideo(\''.htmlspecialchars($row['video_url']).'\')">
                                                <i class="fa-solid fa-play"></i> Reproducir
                                            </button>
                                            <button onclick="abrirModal(\'info'.$row['id_contenido'].'\')">
                                                <i class="fa-solid fa-circle-info"></i> Info
                                            </button>
                                            <form method="POST" action="favorito_action.php" style="display:inline;">
                                                <input type="hidden" name="id_contenido" value="'.$row['id_contenido'].'">
                                                <button type="submit" class="boton activo">
                                                    <i class="fa-solid fa-heart"></i> Quitar de Favoritos
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>';
                            }
                        } else {
                            echo "<p style='color:white; text-align:center; width:100%;'>No tienes favoritos aún.</p>";
                        }
                        $stmt->close();
                        $conn->close();
                        ?>
                    </div>
                </div>

                <button role="button" id="flecha-derecha" class="flecha-derecha">
                    <i class="fa-solid fa-angle-right"></i>
                </button>                
            </div>
        </div>

        <footer class="footer">
            <div class="footer-contenido">
                <div class="footer-logo">
                    <h2 id="footer-logo">Wolfgang</h2>
                    <p id="footer-desc">Tu portal de películas y libros favoritos.</p>
                </div>
                <div class="footer-idioma">
                    <label for="idioma">🌍 IDIOMA:</label>
                    <select id="idioma">
                        <option value="es">Español</option>
                        <option value="en">English</option>
                    </select>
                </div>
            </div>
            <div class="footer-copy">
                <p>© 2025 Wolfgang. Todos los derechos reservados.</p>
            </div>
        </footer>
    </main>

    <!-- MODALES BÁSICOS -->
    <div id="videoModal" class="modal">
        <div class="modal-contenido">
            <span class="cerrar" onclick="cerrarVideo()">&times;</span>
            <div class="video-container">
                <iframe id="videoFrame" src="" frameborder="0" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>