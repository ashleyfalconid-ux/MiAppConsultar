<?php include __DIR__.'/layout/header.php'; ?>

<div class="container mt-5 text-center">
<!-- <div class="row justify-content-center"> -->
    <h2>Inicio de sesión</h2>
    <form action="/index.php?accion=procesarLogin" method="post">
        <div class="mb-5">
            <label for="usuario" class="form-label">Usuario:</label>
            <input type="text" class="form-control" id="usuario" name="usuario" required>
        </div>
        <div class="mb-5">
            <label for="clave" class="form-label">Clave:</label>
            <input type="password" class="form-control" id="clave" name="clave" required>
        </div>
        <button type="submit" class="btn btn-success">Iniciar sesión</button>
        <a class="btn btn-primary" href="index.php?accion=inicio">Regresar al inicio</a>
    
    </form>

</div>

<?php include __DIR__.'/layout/footer.php'; ?>