<?php 
require_once __DIR__.'/../../controlador/AlumnoControlador.php';

// Obtener todos los alumnos
$alumnos = AlumnoControlador::obtenerTodos();
$totalAlumnos = count($alumnos);

include __DIR__.'/../layout/header.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">Listado de Estudiantes</h2>
    


    <table class="table table-hover table-bordered shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Cedula</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($alumnos as $a): ?>
            <tr>
                <td><?= $a['id']; ?></td>
                <td><?= $a['nombre']; ?></td>
                <td><?= $a['apellido']; ?></td>
                <td><?= $a['cedula']; ?></td>
                <td><?= $a['email']; ?></td>
                
                <td>
                    <button 
                            class="btn btn-sm btn-info btn-ver" 
                            data-id="<?= $a['id'] ?>"
                            data-cedula="<?= ($a['cedula']) ?>"
                            data-nombres="<?= ($a['nombre']) ?>"
                            data-apellidos="<?= ($a['apellido']) ?>"
                            data-correo="<?= ($a['email']) ?>"
                            data-fecha="<?= ($a['fecha_nacimiento']) ?>" >
                            <i class="bi bi-eye"></i>
                            Ver
                        </button>

                        <a href="index.php?accion=editarAlumno&id=<?= $a['id'] ?>" 
                        class="btn btn-sm btn-warning" title="Modificar">Modificar</a>

                        <a href="index.php?accion=eliminarAlumno&id=<?= $a['id'] ?>"
                        class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este alumno?');">
                        <i class="bi bi-trash"></i> Eliminar
                        </a>
                </td>     
            </tr> 
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="index.php?accion=menu" class="btn btn-secondary mt-3">Volver al Menú</a>
</div>

 <div class="modal fade" id="modalVerAlumno" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Detalles del Estudiante</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Cédula:</strong> <span id="view_cedula"></span></p>
        <p><strong>Nombre:</strong> <span id="view_nombre"></span></p>
        <p><strong>Apellido:</strong> <span id="view_apellido"></span></p>
        <p><strong>Email:</strong> <span id="view_email"></span></p>
        <p><strong>Fecha Nacimiento:</strong> <span id="view_fecha"></span></p>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const botonesVer = document.querySelectorAll('.btn-ver');
    
    botonesVer.forEach(boton => {
        boton.addEventListener('click', function() {
            // Rellenar datos en el modal
            document.getElementById('view_cedula').textContent = this.dataset.cedula;
            document.getElementById('view_nombre').textContent = this.dataset.nombres;
            document.getElementById('view_apellido').textContent = this.dataset.apellidos;
            document.getElementById('view_email').textContent = this.dataset.correo;
            document.getElementById('view_fecha').textContent = this.dataset.fecha;
            
            // Abrir el modal
            const modal = new bootstrap.Modal(document.getElementById('modalVerAlumno'));
            modal.show();
        });
    });
});
</script>

<?php include __DIR__.'/../layout/footer.php'; ?>