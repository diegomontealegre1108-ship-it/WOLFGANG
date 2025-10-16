<?php
include("conexion.php");

$sql = "SELECT * FROM contenido";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo '
    <div class="pelicula">
        <img src="'.$row['imagen'].'" alt="'.$row['titulo'].'">
        <div class="overlay">
            <h3>'.$row['titulo'].'</h3>
            <p>'.$row['descripcion'].'</p>
            <div class="buttons">
                <button onclick="abrirVideo(\'videos/'.$row['id_contenido'].'.mp4\')"><i class="fa-solid fa-play"></i> Reproducir</button>
                <button onclick="abrirModal(\'info'.$row['id_contenido'].'\')"><i class="fa-solid fa-circle-info"></i> Info</button>
            </div>
        </div>
    </div>';
}
?>