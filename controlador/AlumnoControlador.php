<?php
require_once __DIR__ . '/../dao/AlumnoDAO.php';
require_once __DIR__ . '/../modelo/Alumno.php';

class AlumnoControlador {
  
    public static function guardarAlumno($nombre, $apellido, $cedula, $email, $fecha_nacimiento) {
        $alumno = new Alumno();
        $alumno->nombre = $nombre;
        $alumno->apellido = $apellido;
        $alumno->cedula = $cedula;
        $alumno->email = $email;
        $alumno->fecha_nacimiento = $fecha_nacimiento;

        $alumnoDao = new AlumnoDao();
        return $alumnoDao->registar($alumno);
    }

    public static function obtenerTodos() {
        $alumnoDao = new AlumnoDao();
        return $alumnoDao->listarTodos();
    }

    public static function procesarReegistro(){
        $alumno = new Alumno();
        $alumno->nombre = $_POST['nombre'];
        $alumno->apellido = $_POST['apellido'];
        $alumno->cedula = $_POST['cedula'];
        $alumno->email = $_POST['email'];
        $alumno->fecha_nacimiento = $_POST['fecha_nacimiento'];

        $alumnoDao = new AlumnoDao();
        if ($alumnoDao->registar($alumno)) {
            header('Location: index.php?accion=consultarAlumnos&mensaje=Alumno registrado exitosamente');
        } else {
            echo "Error al registrar el alumno.";
        }
        exit;

    }
    public static function obtenerPorId($id) {
        $alumnoDao = new AlumnoDao();
        return $alumnoDao->buscarPorId($id);
    }

    public static function procesarActualizacion() {
        $alumno = new Alumno();
        $alumno->id = $_POST['id'];
        $alumno->nombre = $_POST['nombre'];
        $alumno->apellido = $_POST['apellido'];
        $alumno->cedula = $_POST['cedula'];
        $alumno->email = $_POST['email'];
        $alumno->fecha_nacimiento = $_POST['fecha_nacimiento'];
        
        $alumnoDao = new AlumnoDao();
        
        $filasAfectadas = $alumnoDao->actualizar($alumno);
        if ($filasAfectadas > 0) {
            header('Location: index.php?accion=consultarAlumnos&mensaje=Alumno actualizado exitosamente');
        } else {
            header('Location: index.php?accion=consultarAlumnos&mensaje=No se realizaron cambios en el alumno');
            }
        exit;
    }

    public static function eliminar($id) {
        $dao = new AlumnoDAO();
        $filasAfectadas = $dao->eliminar($id);

        if ($filasAfectadas > 0) {
            header("Location: index.php?accion=consultarAlumnos&mensaje=eliminado");
        } else {
            header("Location: index.php?accion=consultarAlumnos&mensaje=error");
        }
        exit;
    }
}