<?php 
include __DIR__.'/layout/header.php'; ?>

<div class="container mt-5 text-center">
    <div class="d-flex align-items-center mb-4">
        <h2 class="m-0">Menú Principal</h2>
    </div>
    
    <p class="mb-4">Bienvenido, <?php echo isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'Invitado'; ?>!</p>
    <a class="btn btn-secondary mb-4" href="index.php?accion=logout">Cerrar sesión</a>




     <div class="row mb-5">
        <div class="col-md-4 mb-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h5 class="card-title">Alumnos</h5>
                    <p class="card-text">Gestión de estudiantes.</p>
                    <div class="d-flex justify-content-center gap-2">
                        
                        <a href="../index.php?accion=consultarAlumnos" class="btn btn-outline-secondary btn-sm">Consultar</a>
                    </div>
                </div>
            </div>
        </div>

       
</div>
    

<?php include __DIR__.'/layout/footer.php'; ?>