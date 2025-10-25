function login() {
    let usuario = document.getElementById('usuario').value.trim();
    let clave = document.getElementById('clave').value.trim();

    fetch("login.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ usuario, clave })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.href = "dashboard.php";
        } else {
            alert("Usuario o contraseña incorrectos");
        }
    });
}

function cerrarSesion() {
    fetch("logout.php").then(() => {
        window.location.href = "index.php";
    });
}

function mostrarSeccion(seccion) {
    let contenido = document.getElementById("seccion-contenido");
    if (seccion === "produccion") {
        fetch("produccion_form.php")
            .then(res => res.text())
            .then(html => { contenido.innerHTML = html; });
    } else if (seccion === "inventario") {
        contenido.innerHTML = "<h2>📊 Inventario</h2><p>Control del inventario de aguacates en almacen.</p>";
    } else if (seccion === "reportes") {
        // Cargar reportes.html por AJAX
        fetch("reportes.html")
            .then(res => res.text())
            .then(html => { contenido.innerHTML = html; });
    } else if (seccion === "personal") {
        contenido.innerHTML = "<h2>👥 Personal</h2><p>Aqui se dara de alta el personal.</p>";
    } else if (seccion === "tierras") {
        contenido.innerHTML = "<h2>🏠 Tierras</h2><p>Aqui se registraran las localidades de tierras para mantener registro.</p>";
    } else if (seccion === "usuarios") {
        // Cargar el formulario de usuarios por AJAX
        fetch("usuarios_form.php")
            .then(res => res.text())
            .then(html => {
                contenido.innerHTML = html;
            });
    }
}
