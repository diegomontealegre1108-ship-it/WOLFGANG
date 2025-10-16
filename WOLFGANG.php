<?php 
session_start();
include("conexion.php"); 

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Obtener favoritos del usuario si está logueado
$fav_ids = [];
if (isset($_SESSION['id_usuario'])) {
    $sq = $conn->prepare("SELECT id_contenido FROM favoritos WHERE id_usuario = ?");
    $sq->bind_param("i", $_SESSION['id_usuario']);
    $sq->execute();
    $r = $sq->get_result();
    while ($rr = $r->fetch_assoc()) {
        $fav_ids[] = (int)$rr['id_contenido'];
    }
    $sq->close();
}
?>

<!DOCTYPE html>

<head>
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WOLFGANG</title>
    
    <link rel="stylesheet" href="style.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Epunda+Sans:ital,wght@0,300..900;1,300..900&family=Epunda+Slab:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

    <header>

        <div class="contenedor">
            
            <h2 class="logotipo">WOLFGANG</h2>
        
                <form action="buscar.php" method="GET" class="barra-busqueda">
                  
                  <input type="text" name="q" placeholder="Buscar películas o libros..." required>
                  <button type="submit"><i class="fa-solid fa-search"></i></button>
                
                </form>
            
            <nav>
        
                <a class="activo" href="">INICIO</a>
                <a href="">PELICULAS</a>
                <a href="">LIBROS</a>
                <a href="http://localhost/wolfgang/favoritos.php">FAVORITOS</a>
                <a href="">PERFIL</a>
                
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

        <div class="pelicula-principal" style="background: linear-gradient(rgba(0, 0, 0, .50), rgba(0, 0, 0, .50)), url('imagenes/fondo.jpg'); background-size: cover; background-position: center;">

            <div class="contenedor">

                <h3 class="titulo">Scary Stories to Tell In The Dark</h3>
                <p class="descripcion">

                    En Scary Stories to Tell in the Dark (2019), ambientada en Halloween de 1968, un grupo de 
                    adolescentes de un pequeño pueblo se topa con un viejo libro de terror escrito por Sarah Bellows, una 
                    joven que vivió aislada y rodeada de misteriosas leyendas. Lo que parece solo un objeto curioso pronto 
                    se convierte en una pesadilla: las historias del libro empiezan a escribirse solas y a volverse 
                    realidad, persiguiendo a cada uno de los protagonistas.
                    
                    Mientras intentan sobrevivir y descubrir la verdad detrás de Sarah y su familia, los chicos se 
                    enfrentan a sus propios miedos, a criaturas escalofriantes y a un pasado oscuro que conecta la maldición 
                    con los secretos del pueblo.

                </p>

                <div class="botones-principales">
                    <button role="button" class="boton" onclick="abrirVideo('PELICULAS/HISTORIAS DE MIEDO.mp4')"><i class="fa-solid fa-play"></i> REPRODUCIR</button>
                    <button role="button" class="boton" onclick="abrirModal('infoModal')"><i class="fa-solid fa-circle-info"></i> INFORMACIÓN</button>
                    <button role="button" class="boton" onclick="leerPDF('libros/HISTORIAS DE MIEDO.pdf')"><i class="fa-solid fa-book"></i> LEER</button>
                </div>
            </div>

        </div>

        <!-- ========================= -->
        <!-- 🎬 CARRUSEL PELICULAS -->
        <!-- ========================= -->


<div class="peliculas-contenedor">

    <div class="contenedor-titulo-controles">
        <h3>Películas Recomendadas</h3>
        <div class="indicadores"></div>
    </div>

    <div class="contenedor-principal">
        <button role="button" id="flecha-izquierda" class="flecha-izquierda">
            <i class="fa-solid fa-angle-left"></i>
        </button> 

<div class="contenedor-carrusel">
    <div class="carrusel">
        <?php
        $query = "SELECT * FROM contenido WHERE tipo='pelicula'";
        $result = mysqli_query($conn, $query);

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $titulo = htmlspecialchars($row['titulo'], ENT_QUOTES, 'UTF-8');
                $descripcion = htmlspecialchars($row['descripcion'], ENT_QUOTES, 'UTF-8');
                $imagen = htmlspecialchars($row['imagen'], ENT_QUOTES, 'UTF-8');
                $video_url = htmlspecialchars($row['video_url'], ENT_QUOTES, 'UTF-8'); // 👈 CORREGIDO
                $id = $row['id_contenido'];
                
                if (strlen($descripcion) > 100) {
                    $descripcion = substr($descripcion, 0, 100) . '...';
                }
        ?>
            <div class="pelicula">
                <img src="<?php echo $imagen; ?>" alt="<?php echo $titulo; ?>">
                <div class="overlay">
                    <h3><?php echo $titulo; ?></h3>
                    <p><?php echo $descripcion; ?></p>
                    <div class="buttons">
                        <!-- 👇 CORREGIDO - usa video_url 👇 -->
                        <button onclick="abrirVideo('<?php echo $video_url; ?>')">
                            <i class="fa-solid fa-play"></i> Reproducir
                        </button>
                        <button onclick="abrirModal('info<?php echo $id; ?>')">
                            <i class="fa-solid fa-circle-info"></i> Info
                        </button>
                    </div>
                </div>
            </div>
        <?php
            }
        }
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



<!--BOTON INFORMACION PANEL PRINCIPAL -->

<div id="infoModal" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarModal('infoModal')">&times;</span>
    <h2>Scary Stories to Tell in the Dark</h2><br>
    <p>Año: 2019</p><br>
    <p>Duración: 108 min</p><br>
    <p>Género: Terror, Misterio, Suspenso</p><br>
    <p>Sinopsis: En un pequeño pueblo en 1968, un grupo de jóvenes descubre un misterioso libro de terror que convierte sus peores miedos en realidad...</p><br>

    <div class="botones-accion">
      <a href="libros/HISTORIAS DE MIEDO.pdf" download class="boton">
        <i class="fa-solid fa-download"></i> DESCARGAR
      </a>
      <button role="button" class="boton" onclick="toggleFavorito(this)" data-id="9">
        <i class="fa-solid fa-heart"></i> FAVORITO
      </button>
      <button role="button" class="boton-visto" onclick="toggleVisto(this)">
        <i class="fa-solid fa-eye"></i> VISTO
      </button>
    </div>
  </div>
</div>




<!-- ========================= -->
<!-- 🎬 MODALES HP1 -->
<!-- ========================= -->


<!-- INFORMACION HARRY POTTER Y LA PIEDRA FILOSOFAL -->

<div id="infoHP1" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarModal('infoHP1')">&times;</span>
    <h2>Harry Potter y la Piedra Filosofal</h2><br>
    <p>Año: 2001</p><br>
    <p>Duración: 152 min</p><br>
    <p>Género: Fantasía, Aventura</p><br>
    <p>Sinopsis: Harry descubre que es un mago y entra en Hogwarts...</p><br>

    <div class="botones-accion">
      <a href="LIBROS/Harry Potter y la Piedra Filosofal 1.pdf" download class="boton">
        <i class="fa-solid fa-download"></i> DESCARGAR
      </a>
      <button role="button" class="boton" onclick="toggleFavorito(this)" data-id="1">
        <i class="fa-solid fa-heart"></i> FAVORITO
      </button>
      <button class="boton-visto" onclick="toggleVisto(this)">
        <i class="fa-solid fa-eye"></i> VISTO
      </button>
      <button class="boton" onclick="abrirModal('leerHP1')">
        <i class="fa-solid fa-book-open"></i> LEER
      </button>
    </div>
  </div>
</div>

<!-- LIBRO HARRY POTTER Y LA PIEDRA FILOSOFAL -->

<div id="leerHP1" class="modal">
  <div class="modal-contenido modal-lectura">
    <span class="cerrar" onclick="cerrarModal('leerHP1')">&times;</span>
    <h2>Harry Potter y la Piedra Filosofal - Lectura</h2>
    <div class="pdf-viewer">
      <embed src="LIBROS/Harry Potter y La Piedra Filosofal 1.pdf" type="application/pdf" width="100%" height="600px" />
    </div>
  </div>
</div>

<!-- ========================= -->
<!-- 🎬 MODALES HP2 -->
<!-- ========================= -->


<!-- INFORMACION HARRY POTTER Y LA CAMARA SECRETA -->

<div id="infoHP2" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarModal('infoHP2')">&times;</span>
    <h2>Harry Potter y la Cámara Secreta</h2><br>
    <p>Año: 2002</p><br>
    <p>Duración: 161 min</p><br>
    <p>Género: Fantasía, Aventura</p><br>
    <p>Sinopsis: Una voz misteriosa guía a Harry hacia un oscuro secreto escondido en Hogwarts.</p><br>

    <div class="botones-accion">
      <a href="LIBROS/Harry Potter y La Camara Secreta 2.pdf" download class="boton">
        <i class="fa-solid fa-download"></i> DESCARGAR
      </a>
      <button class="boton" onclick="toggleFavorito(this)" data-id="2">
        <i class="fa-solid fa-heart"></i> FAVORITO
      </button>
      <button class="boton-visto" onclick="toggleVisto(this)">
        <i class="fa-solid fa-eye"></i> VISTO
      </button>
      <button class="boton" onclick="abrirModal('leerHP2')">
        <i class="fa-solid fa-book-open"></i> LEER
      </button>
    </div>
  </div>
</div>

<!-- LIBRO HARRY POTTER Y LA CAMARA SECRETA -->

<div id="leerHP2" class="modal">
  <div class="modal-contenido modal-lectura">
    <span class="cerrar" onclick="cerrarModal('leerHP2')">&times;</span>
    <h2>Harry Potter y la Cámara Secreta - Lectura</h2>
    <div class="pdf-viewer">
      <embed src="LIBROS/Harry Potter y La Camara Secreta 2.pdf" type="application/pdf" width="100%" height="600px" />
    </div>
  </div>
</div>

<!-- ========================= -->
<!-- 🎬 MODALES HP3 -->
<!-- ========================= -->


<!-- INFORMACION HARRY POTTER Y EL PRISIONERO DE AZKABAN -->

<div id="infoHP3" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarModal('infoHP3')">&times;</span>
    <h2>Harry Potter y el Prisionero de Azkaban</h2><br>
    <p>Año: 2004</p><br>
    <p>Duración: 142 min</p><br>
    <p>Género: Fantasía, Aventura</p><br>
    <p>Sinopsis: La fuga de un peligroso prisionero amenaza el mundo mágico y la vida de Harry.</p><br>

    <div class="botones-accion">
      <a href="LIBROS/Harry Potter y El Prisionero de Azkaban 3.pdf" download class="boton">
        <i class="fa-solid fa-download"></i> DESCARGAR
      </a>
      <button class="boton" onclick="toggleFavorito(this)" data-id="3">
        <i class="fa-solid fa-heart"></i> FAVORITO
      </button>
      <button class="boton-visto" onclick="toggleVisto(this)">
        <i class="fa-solid fa-eye"></i> VISTO
      </button>
      <button class="boton" onclick="abrirModal('leerHP3')">
        <i class="fa-solid fa-book-open"></i> LEER
      </button>
    </div>
  </div>
</div>

<!-- LIBRO HARRY POTTER Y EL PRISIONERO DE AZKABAN -->

<div id="leerHP3" class="modal">
  <div class="modal-contenido modal-lectura">
    <span class="cerrar" onclick="cerrarModal('leerHP3')">&times;</span>
    <h2>Harry Potter y el Prisionero de Azkaban - Lectura</h2>
    <div class="pdf-viewer">
      <embed src="LIBROS/Harry Potter y El Prisionero de Azkaban 3.pdf" type="application/pdf" width="100%" height="600px" />
    </div>
  </div>
</div>

<!-- ========================= -->
<!-- 🎬 MODALES HP4 -->
<!-- ========================= -->


<!-- INFORMACION HARRY POTTER Y EL CALIZ DEL FUEGO -->

<div id="infoHP4" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarModal('infoHP4')">&times;</span>
    <h2>Harry Potter y el Cáliz de Fuego </h2><br>
    <p>Año: 2005</p><br>
    <p>Duración: 157 min</p><br>
    <p>Género: Fantasía, Aventura</p><br>
    <p>Sinopsis:  Harry es forzado a participar en un torneo mortal que cambiará su destino.</p><br>

    <div class="botones-accion">
      <a href="LIBROS/Harry Potter y El Caliz del Fuego 4.pdf" download class="boton">
        <i class="fa-solid fa-download"></i> DESCARGAR
      </a>
      <button class="boton" onclick="toggleFavorito(this)" data-id="4">
        <i class="fa-solid fa-heart"></i> FAVORITO
      </button>
      <button class="boton-visto" onclick="toggleVisto(this)">
        <i class="fa-solid fa-eye"></i> VISTO
      </button>
      <button class="boton" onclick="abrirModal('leerHP4')">
        <i class="fa-solid fa-book-open"></i> LEER
      </button>
    </div>
  </div>
</div>

<!-- LIBRO HARRY POTTER Y EL CALIZ DEL FUEGO  -->

<div id="leerHP4" class="modal">
  <div class="modal-contenido modal-lectura">
    <span class="cerrar" onclick="cerrarModal('leerHP4')">&times;</span>
    <h2>Harry Potter y el Cáliz de Fuego  - Lectura</h2>
    <div class="pdf-viewer">
      <embed src="LIBROS/Harry Potter y El Caliz del Fuego 4.pdf" type="application/pdf" width="100%" height="600px" />
    </div>
  </div>
</div>


<!-- ========================= -->
<!-- 🎬 MODALES HP5 -->
<!-- ========================= -->


<!-- INFORMACION HARRY POTTER Y LA ORDEN DEL FENIX -->

<div id="infoHP5" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarModal('infoHP5')">&times;</span>
    <h2>Harry Potter y la Orden del Fénix</h2><br>
    <p>Año: 2007</p><br>
    <p>Duración: 138 min</p><br>
    <p>Género: Fantasía, Aventura</p><br>
    <p>Sinopsis:  Una nueva amenaza surge mientras Harry lidera la rebelión contra la oscuridad.</p><br>

    <div class="botones-accion">
      <a href="LIBROS/Harry Potter y La Orden del Fenix 5.pdf" download class="boton">
        <i class="fa-solid fa-download"></i> DESCARGAR
      </a>
      <button class="boton" onclick="toggleFavorito(this)" data-id="5">
        <i class="fa-solid fa-heart"></i> FAVORITO
      </button>
      <button class="boton-visto" onclick="toggleVisto(this)">
        <i class="fa-solid fa-eye"></i> VISTO
      </button>
      <button class="boton" onclick="abrirModal('leerHP5')">
        <i class="fa-solid fa-book-open"></i> LEER
      </button>
    </div>
  </div>
</div>

<!-- LIBRO HARRY POTTER Y LA ORDEN DEL FENIX  -->

<div id="leerHP5" class="modal">
  <div class="modal-contenido modal-lectura">
    <span class="cerrar" onclick="cerrarModal('leerHP5')">&times;</span>
    <h2>Harry Potter y la Orden del Fénix  - Lectura</h2>
    <div class="pdf-viewer">
      <embed src="LIBROS/Harry Potter y La Orden del Fenix 5.pdf" type="application/pdf" width="100%" height="600px" />
    </div>
  </div>
</div>

<!-- ========================= -->
<!-- 🎬 MODALES HP6 -->
<!-- ========================= -->


<!-- INFORMACION HARRY POTTER Y EL MISTERIO DEL PRINCIPE -->

<div id="infoHP6" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarModal('infoHP6')">&times;</span>
    <h2>Harry Potter y el Misterio del Príncipe</h2><br>
    <p>Año: 2009</p><br>
    <p>Duración: 153 min</p><br>
    <p>Género: Fantasía, Aventura</p><br>
    <p>Sinopsis:  Secretos del pasado de Voldemort salen a la luz y ponen en riesgo el futuro.</p><br>

    <div class="botones-accion">
      <a href="LIBROS/Harry Potter y El Misterio del Principe 6.pdf" download class="boton">
        <i class="fa-solid fa-download"></i> DESCARGAR
      </a>
      <button class="boton" onclick="toggleFavorito(this)" data-id="6">
        <i class="fa-solid fa-heart"></i> FAVORITO
      </button>
      <button class="boton-visto" onclick="toggleVisto(this)">
        <i class="fa-solid fa-eye"></i> VISTO
      </button>
      <button class="boton" onclick="abrirModal('leerHP6')">
        <i class="fa-solid fa-book-open"></i> LEER
      </button>
    </div>
  </div>
</div>

<!-- LIBRO HARRY POTTER Y EL MISTERIO DEL PRINCIPE  -->

<div id="leerHP6" class="modal">
  <div class="modal-contenido modal-lectura">
    <span class="cerrar" onclick="cerrarModal('leerHP6')">&times;</span>
    <h2>Harry Potter y el Misterio del Príncipe  - Lectura</h2>
    <div class="pdf-viewer">
      <embed src="LIBROS/Harry Potter y El Misterio del Principe 6.pdf" type="application/pdf" width="100%" height="600px" />
    </div>
  </div>
</div>

<!-- ========================= -->
<!-- 🎬 MODALES HP7 P1 -->
<!-- ========================= -->


<!-- INFORMACION HARRY POTTER Y LAS RELIQUIAS DE LA MUERTE -->

<div id="infoHP7" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarModal('infoHP7')">&times;</span>
    <h2>Harry Potter y las Reliquias de la Muerte: Parte 1</h2><br>
    <p>Año: 2010</p><br>
    <p>Duración: 146 min</p><br>
    <p>Género: Fantasía, Aventura</p><br>
    <p>Sinopsis:  Harry, Ron y Hermione huyen de Hogwarts en busca de los horrocruxes.</p><br>

    <div class="botones-accion">
      <a href="LIBROS/Harry Potter y Las Reliquias de la Muerte 7.pdf" download class="boton">
        <i class="fa-solid fa-download"></i> DESCARGAR
      </a>
      <button class="boton" onclick="toggleFavorito(this)" data-id="7">
        <i class="fa-solid fa-heart"></i> FAVORITO
      </button>
      <button class="boton-visto" onclick="toggleVisto(this)">
        <i class="fa-solid fa-eye"></i> VISTO
      </button>
      <button class="boton" onclick="abrirModal('leerHP7')">
        <i class="fa-solid fa-book-open"></i> LEER
      </button>
    </div>
  </div>
</div>

<!-- LIBRO HARRY POTTER Y EL MISTERIO DEL PRINCIPE  -->

<div id="leerHP7" class="modal">
  <div class="modal-contenido modal-lectura">
    <span class="cerrar" onclick="cerrarModal('leerHP7')">&times;</span>
    <h2>Harry Potter y las Reliquias de la Muerte - Lectura</h2>
    <div class="pdf-viewer">
      <embed src="LIBROS/Harry Potter y Las Reliquias de la Muerte 7.pdf" type="application/pdf" width="100%" height="600px" />
    </div>
  </div>
</div>

<!-- ========================= -->
<!-- 🎬 MODALES HP7 P2 -->
<!-- ========================= -->


<!-- INFORMACION HARRY POTTER Y LAS RELIQUIAS DE LA MUERTE -->

<div id="infoHP8" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarModal('infoHP8')">&times;</span>
    <h2>Harry Potter y las Reliquias de la Muerte: Parte 2</h2><br>
    <p>Año: 2011</p><br>
    <p>Duración: 130 min</p><br>
    <p>Género: Fantasía, Aventura</p><br>
    <p>Sinopsis:  La batalla final por Hogwarts decidirá el destino del mundo mágico.</p><br>

    <div class="botones-accion">
      <a href="LIBROS/Harry Potter y Las Reliquias de la Muerte 7.pdf" download class="boton">
        <i class="fa-solid fa-download"></i> DESCARGAR
      </a>
      <button class="boton" onclick="toggleFavorito(this)" data-id="8">
        <i class="fa-solid fa-heart"></i> FAVORITO
      </button>
      <button class="boton-visto" onclick="toggleVisto(this)">
        <i class="fa-solid fa-eye"></i> VISTO
      </button>
      <button class="boton" onclick="abrirModal('leerHP8')">
        <i class="fa-solid fa-book-open"></i> LEER
      </button>
    </div>
  </div>
</div>

<!-- LIBRO HARRY POTTER Y LAS RELIQUIAS DE LA MUERTE -->

<div id="leerHP8" class="modal">
  <div class="modal-contenido modal-lectura">
    <span class="cerrar" onclick="cerrarModal('leerHP8')">&times;</span>
    <h2>Harry Potter y las Reliquias de la Muerte - Lectura</h2>
    <div class="pdf-viewer">
      <embed src="LIBROS/Harry Potter y Las Reliquias de la Muerte 7.pdf" type="application/pdf" width="100%" height="600px" />
    </div>
  </div>
</div>

<?php
// Ejecutar query nuevamente para los modales
$modal_query = "SELECT * FROM contenido WHERE tipo='pelicula'";
$modal_result = mysqli_query($conn, $modal_query);

while ($row = mysqli_fetch_assoc($modal_result)) {
    $esFavorito = in_array((int)$row['id_contenido'], $fav_ids);
    
    // Determinar si tiene libro (PDF) disponible - CORREGIDO
    $tieneLibro = !empty($row['libro_pdf']); // ← usa el nombre correcto de tu columna
?>
<div id="info<?php echo $row['id_contenido']; ?>" class="modal">
    <div class="modal-contenido">
        <span class="cerrar" onclick="cerrarModal('info<?php echo $row['id_contenido']; ?>')">&times;</span>
        
        <div class="info-container">
            <div class="info-details">
                <h2><?php echo htmlspecialchars($row['titulo']); ?></h2>
                
                <!-- Información básica -->
                <p><strong>Año:</strong> <?php echo htmlspecialchars($row['anio'] ?? 'N/A'); ?></p>
                <p><strong>Duración:</strong> <?php echo htmlspecialchars($row['duracion'] ?? 'N/A'); ?></p>
                <p><strong>Género:</strong> <?php echo htmlspecialchars($row['genero'] ?? 'N/A'); ?></p>
                
                <p><strong>Descripción:</strong></p>
                <p class="sinopsis"><?php echo htmlspecialchars($row['descripcion']); ?></p>
                
                <!-- Botones de acción CORREGIDOS -->
                <div class="botones-accion">
                    <!-- Botón Reproducir Video -->
                    <button onclick="abrirVideo('<?php echo htmlspecialchars($row['video_url']); ?>')">
                        <i class="fa-solid fa-play"></i> REPRODUCIR
                    </button>
                    
                    <!-- Botón Descargar PDF (solo si tiene libro) CORREGIDO -->
                    <?php if ($tieneLibro): ?>
                    <a href="<?php echo htmlspecialchars($row['libro_pdf']); ?>" download class="boton">
                        <i class="fa-solid fa-download"></i> DESCARGAR PDF
                    </a>
                    <?php endif; ?>
                    
                    <!-- Botón de favoritos -->
                    <?php if (isset($_SESSION['id_usuario'])): ?>
                    <button onclick="toggleFavorito(this)" 
                            data-id="<?php echo $row['id_contenido']; ?>" 
                            class="boton <?php echo $esFavorito ? 'activo' : ''; ?>">
                        <i class="fa-solid fa-heart"></i> 
                        <?php echo $esFavorito ? 'QUITAR FAVORITO' : 'FAVORITO'; ?>
                    </button>
                    <?php else: ?>
                    <button onclick="abrirModal('loginModal')" class="boton">
                        <i class="fa-solid fa-heart"></i> FAVORITO
                    </button>
                    <?php endif; ?>
                    
                    <!-- Botón Visto -->
                    <button class="boton-visto" onclick="toggleVisto(this)">
                        <i class="fa-solid fa-eye"></i> VISTO
                    </button>
                    
                    <!-- Botón Leer PDF (solo si tiene libro) CORREGIDO -->
                    <?php if ($tieneLibro): ?>
                    <button class="boton" onclick="leerPDF('<?php echo htmlspecialchars($row['libro_pdf']); ?>')">
                        <i class="fa-solid fa-book-open"></i> LEER PDF
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
}
?>

<!-- ========================= -->
<!-- 🎬 PELICULA PANEL PRINCIPAL -->
<!-- ========================= -->

<div id="videoModal" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarVideo()">&times;</span>
    <div class="video-container">
      <iframe id="videoFrame" src="" frameborder="0" allowfullscreen></iframe>
    </div>
  </div>
</div>

<!-- VENTANA LECTURA PDF PANEL PRINCIPAL -->
    
    <div id="pdfModal" class="modal">
      <div class="modal-contenido">
        <span class="cerrar" onclick="cerrarPDF()">&times;</span>
        <iframe id="visorPDF" src="" width="100%" height="600px"></iframe>
      </div>
    </div>



<!-- ============================= -->
<!-- MODAL INICIAR SESIÓN -->
<!-- ============================= -->

<div id="loginModal" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarModal('loginModal')">&times;</span>
    <h2>Iniciar Sesión</h2>
    <form action="login.php" method="POST">
      <label for="loginEmail">Correo Electrónico</label>
      <input type="email" name="correo" id="loginEmail" placeholder="Tu correo..." required>

      <label for="loginPassword">Contraseña</label>
      <input type="password" name="contrasena" id="loginPassword" placeholder="Tu contraseña..." required>

      <button type="submit" class="btn-principal">Entrar</button>
    </form>
    <p class="extra">¿No tienes cuenta? <a href="#" onclick="cambiarModal('loginModal','registerModal')">Regístrate aquí</a></p>
  </div>
</div>

<!-- ============================= -->
<!-- MODAL REGISTRO -->
<!-- ============================= -->

<div id="registerModal" class="modal">
  <div class="modal-contenido">
    <span class="cerrar" onclick="cerrarModal('registerModal')">&times;</span>
    <h2>Registrarse</h2>
    <form action="registro.php" method="POST">
      <label for="regName">Nombre Completo</label>
      <input type="text" name="nombre" id="regName" placeholder="Tu nombre..." required>

      <label for="regEmail">Correo Electrónico</label>
      <input type="email" name="correo" id="regEmail" placeholder="Tu correo..." required>

      <label for="regPassword">Contraseña</label>
      <input type="password" name="contrasena" id="regPassword" placeholder="Crea una contraseña..." required>

      <button type="submit" class="btn-principal">Crear Cuenta</button>
    </form>
    <p class="extra">¿Ya tienes cuenta? <a href="#" onclick="cambiarModal('registerModal','loginModal')">Inicia Sesión</a></p>
  </div>
</div>



<!---SCRIPT--->

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="script.js"></script>
    

</body>

</html>