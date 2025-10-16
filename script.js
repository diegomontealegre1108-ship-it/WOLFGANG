const fila = document.querySelector('.contenedor-carrusel');
const peliculas = document.querySelectorAll('.pelicula');

const flechaIzquierda = document.getElementById('flecha-izquierda');
const flechaDerecha = document.getElementById('flecha-derecha');

// Flecha derecha
flechaDerecha.addEventListener('click', () => {
    fila.scrollLeft += fila.offsetWidth;

    const indicadorActivo = document.querySelector('.indicadores .activo');
    if (indicadorActivo && indicadorActivo.nextElementSibling) {
        indicadorActivo.nextElementSibling.classList.add('activo');
        indicadorActivo.classList.remove('activo');
    }
});

// Flecha izquierda
flechaIzquierda.addEventListener('click', () => {
    fila.scrollLeft -= fila.offsetWidth;

    const indicadorActivo = document.querySelector('.indicadores .activo');
    if (indicadorActivo && indicadorActivo.previousElementSibling) {
        indicadorActivo.previousElementSibling.classList.add('activo');
        indicadorActivo.classList.remove('activo');
    }
});

// Paginación
const numeroPaginas = Math.ceil(peliculas.length / 5);
for (let i = 0; i < numeroPaginas; i++) {
    const indicador = document.createElement('button');

    if (i === 0) {
        indicador.classList.add('activo');
    }

    document.querySelector('.indicadores').appendChild(indicador);

    indicador.addEventListener('click', (e) => {
        fila.scrollLeft = i * fila.offsetWidth;
        document.querySelector('.indicadores .activo').classList.remove('activo');
        e.target.classList.add('activo');
    });
}

// Hover
peliculas.forEach((pelicula) => {
    pelicula.addEventListener('mouseenter', (e) => {
        const elemento = e.currentTarget;
        setTimeout(() => {
            peliculas.forEach(p => p.classList.remove('hover'));
            elemento.classList.add('hover');
        }, 300);
    });
});

fila.addEventListener('mouseleave', () => {
    peliculas.forEach(pelicula => pelicula.classList.remove('hover'));
});



// traduccion.js

const traducciones = {
    es: {
        inicio: "INICIO",
        peliculas: "PELICULAS",
        series: "LIBROS",
        destacadas: "FAVORITOS",
        perfil: "PERFIL",
        titulo: "Scary Stories to Tell In The Dark",
        descripcion: `En Scary Stories to Tell in the Dark (2019), ambientada en Halloween de 1968, un grupo de 
                adolescentes de un pequeño pueblo se topa con un viejo libro de terror escrito por Sarah Bellows, una 
                joven que vivió aislada y rodeada de misteriosas leyendas. Lo que parece solo un objeto curioso pronto 
                se convierte en una pesadilla: las historias del libro empiezan a escribirse solas y a volverse 
                realidad, persiguiendo a cada uno de los protagonistas.
                
                Mientras intentan sobrevivir y descubrir la verdad detrás de Sarah y su familia, los chicos se 
                enfrentan a sus propios miedos, a criaturas escalofriantes y a un pasado oscuro que conecta la maldición 
                con los secretos del pueblo.`,
        reproducir: "REPRODUCIR",
        informacion: "INFORMACION",
        leer: "LEER",
        recomendadas: "Peliculas Recomendadas",
        footerDesc: "Tu portal de películas y libros favoritos.",
        copy: "© 2025 Wolfgang. Todos los derechos reservados."
    },
    en: {
        inicio: "HOME",
        peliculas: "MOVIES",
        series: "BOOKS",
        destacadas: "FAVORITES",
        perfil: "PROFILE",
        titulo: "Scary Stories to Tell In The Dark",
        descripcion: `In Scary Stories to Tell in the Dark (2019), set on Halloween 1968, a group of teenagers 
                from a small town stumble upon an old horror book written by Sarah Bellows, 
                a young woman who lived in isolation surrounded by mysterious legends. 
                What seems like just a curious object soon becomes a nightmare: 
                the stories in the book start writing themselves and coming to life, 
                haunting each of the protagonists.
                
                As they try to survive and uncover the truth behind Sarah and her family, 
                the kids face their own fears, terrifying creatures, and a dark past that 
                links the curse to the town's hidden secrets.`,
        reproducir: "PLAY",
        informacion: "INFO",
        leer: "READ",
        recomendadas: "Recommended Movies",
        footerDesc: "Your portal for favorite movies and books.",
        copy: "© 2025 Wolfgang. All rights reserved."
    }
};

const elementos = {
    inicio: document.querySelector("nav a:nth-child(1)"),
    peliculas: document.querySelector("nav a:nth-child(2)"),
    series: document.querySelector("nav a:nth-child(3)"),
    destacadas: document.querySelector("nav a:nth-child(4)"),
    perfil: document.querySelector("nav a:nth-child(5)"),
    titulo: document.querySelector(".pelicula-principal .titulo"),
    descripcion: document.querySelector(".pelicula-principal .descripcion"),
    reproducir: document.querySelectorAll(".pelicula-principal .boton")[0],
    informacion: document.querySelectorAll(".pelicula-principal .boton")[1],
    leer: document.querySelectorAll(".pelicula-principal .boton")[2],
    recomendadas: document.querySelector(".contenedor-titulo-controles h3"),
    footerDesc: document.getElementById("footer-desc"),
    copy: document.querySelector(".footer-copy p")
};

const selectIdioma = document.getElementById("idioma");

selectIdioma.addEventListener("change", (e) => {
    const idioma = e.target.value;
    const textos = traducciones[idioma];

    for (let key in textos) {
        if (elementos[key]) {
            if (elementos[key].tagName === "BUTTON") {
                // Mantener el ícono, solo cambiar el texto
                const icono = elementos[key].querySelector("i");
                elementos[key].innerHTML = "";
                if (icono) elementos[key].appendChild(icono);
                elementos[key].append(" " + textos[key]);
            } else {
                elementos[key].innerHTML = textos[key];
            }
        }
    }

    // Guardar preferencia
    localStorage.setItem("idioma", idioma);
});

// Cargar idioma guardado al entrar
window.addEventListener("DOMContentLoaded", () => {
    const idiomaGuardado = localStorage.getItem("idioma") || "es";
    selectIdioma.value = idiomaGuardado;

    const textos = traducciones[idiomaGuardado];
    for (let key in textos) {
        if (elementos[key]) {
            if (elementos[key].tagName === "BUTTON") {
                // Mantener el ícono, solo cambiar el texto
                const icono = elementos[key].querySelector("i");
                elementos[key].innerHTML = "";
                if (icono) elementos[key].appendChild(icono);
                elementos[key].append(" " + textos[key]);
            } else {
                elementos[key].innerHTML = textos[key];
            }
        }
    }
});

// ----------------------------
// ABRIR / CERRAR MODALES
// ----------------------------
function abrirModal(id) {
  document.getElementById(id).style.display = "block";
}

function cerrarModal(id) {
  document.getElementById(id).style.display = "none";
}

// ----------------------------
// REPRODUCIR VIDEO
// ----------------------------
function abrirVideo(url) {
    console.log("Intentando abrir video:", url); // Para debug
    
    // Si la URL está vacía o no definida
    if (!url || url === '') {
        alert('No hay video disponible para esta película');
        return;
    }
    
    const modal = document.getElementById("videoModal");
    const frame = document.getElementById("videoFrame");
    
    // Para videos locales (MP4, etc.)
    if (url.includes('.mp4') || url.includes('.webm') || url.includes('.avi')) {
        // Crear URL absoluta si es relativa
        if (!url.startsWith('http') && !url.startsWith('/')) {
            url = window.location.origin + '/' + url;
        }
        frame.src = url;
    } 
    // Para YouTube
    else if (url.includes('youtube.com') || url.includes('youtu.be')) {
        // Convertir a embed si es necesario
        if (url.includes('watch?v=')) {
            url = url.replace('watch?v=', 'embed/');
        } else if (url.includes('youtu.be')) {
            url = url.replace('youtu.be/', 'youtube.com/embed/');
        }
        frame.src = url;
    }
    // Para cualquier otra URL
    else {
        frame.src = url;
    }
    
    modal.style.display = "block";
}

function cerrarVideo() {
    const modal = document.getElementById("videoModal");
    const frame = document.getElementById("videoFrame");
    
    // Pausar y limpiar el video
    frame.src = "";
    modal.style.display = "none";
}
// ----------------------------
// LEER PDF
// ----------------------------
function leerPDF(ruta) {
  document.getElementById("visorPDF").src = ruta;
  document.getElementById("pdfModal").style.display = "block";
}

function cerrarPDF() {
  document.getElementById("pdfModal").style.display = "none";
  document.getElementById("visorPDF").src = ""; // limpiar el iframe
}

// ----------------------------
// FAVORITO / VISTO
// ----------------------------

function toggleVisto(boton) {
  boton.classList.toggle("activo");
}

// ----------------------------
// CERRAR MODAL AL HACER CLIC FUERA
// ----------------------------
window.onclick = function(event) {
  const modals = document.querySelectorAll('.modal');
  modals.forEach(modal => {
    if (event.target === modal) {
      modal.style.display = 'none';
      // Si es el modal de video, pausa y limpia
      if (modal.id === "videoModal") {
        cerrarVideo();
      }
      // Si es el modal de PDF, limpia el iframe
      if (modal.id === "pdfModal") {
        cerrarPDF();
      }
    }
  });
};


function abrirVideo(url) {
  let modal = document.getElementById("videoModal");
  let frame = document.getElementById("videoFrame");

  frame.src = url; // metemos la página/stream
  modal.style.display = "block";
}

function cerrarVideo() {
  let modal = document.getElementById("videoModal");
  let frame = document.getElementById("videoFrame");

  frame.src = ""; // limpiamos al cerrar para que deje de sonar
  modal.style.display = "none";
}



// ----------------------------
// FAVORITO php backend
// ----------------------------

function toggleFavorito(btn) {
  // btn puede ser el elemento <button> que tiene data-id
  const id = btn.getAttribute('data-id');
  if (!id) return;
  fetch('favorito_action.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'id_contenido=' + encodeURIComponent(id)
  })
  .then(r => r.json())
  .then(json => {
    if (!json.ok && json.login === false) {
      // no loggeado -> abrir modal login
      abrirModal('loginModal');
      return;
    }
    if (json.ok) {
      if (json.action === 'added') {
        btn.classList.add('activo');
      } else {
        btn.classList.remove('activo');
      }
    } else {
      alert(json.msg || 'Error');
    }
  })
  .catch(err => {
    console.error(err);
    alert('Error en la petición');
  });
}
// ----------------------------

// ==============================
// INDICADOR DE CONEXIÓN - VERIFICACIÓN
// ==============================

function verificarConexionReal() {
    const indicador = document.getElementById('conexion-indicador');
    
    fetch('https://www.google.com', { mode: 'no-cors' })
        .then(() => {
            // Hay conexión real a internet
            indicador.style.background = "green";
            indicador.style.color = "white"; 
            indicador.innerHTML = "🌐 CONECTADO A INTERNET";
        })
        .catch(() => {
            // No hay conexión real
            indicador.style.background = "red";
            indicador.style.color = "white";
            indicador.innerHTML = "❌ SIN INTERNET";
        });
}

// Probar cada 5 segundos
setInterval(verificarConexionReal, 5000);
verificarConexionReal();