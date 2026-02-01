<?php include __DIR__.'/layout/header.php'; ?>

<div class="container mt-5 text-center">
    <h2 class="mt-4">Bienvenido al Sistema de Gestion Academica</h2>
    <p class="lead"> Gestiona eficientemente la información académica de los estudiantes.</p>
    <a class="btn btn-primary" href="index.php?accion=login">Iniciar sesion</a>
</div>
  

<div id="infoCarrusel" class="carousel slide" class="d-block w-100" data-bs-ride="carousel" style="max-width: 700px; margin: auto;">
    
    <div class="carousel-inner text-center">
        <div class="carousel-item active">
            <img src="assets/img/alumnos2.png"  alt="Gestión de Alumnos">
            <h5>Gestión de Alumnos</h5>

        </div>
        <div class="carousel-item">
            <img src="assets/img/docentes.png"  alt="Gestión de Docentes">
            <h5>Gestión de Docentes</h5>
        </div>
        <div class="carousel-item">
            <img src="assets/img/reportes.png"  alt="Reportes del sistema">
            <h5>Reportes y Estadísticas</h5>
        </div>
    </div>

    <!-- Controles -->
    <button class="carousel-control-prev" type="button" data-bs-target="#infoCarrusel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#infoCarrusel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>

</div>



<?php include __DIR__.'/layout/footer.php'; ?>