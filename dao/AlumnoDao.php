<?php
require_once __DIR__.'/../config/conexion.php';
require_once __DIR__.'/../modelo/Alumno.php';

class AlumnoDao{
    public function registar($alumno){
        $pdo = Conexion::conectar();
        $sqlInsert = 'INSERT INTO alumnos (nombre, apellido, cedula, email, fecha_nacimiento) 
                      VALUES (:nombre, :apellido, :cedula, :email, :fecha_nacimiento)';
        
        $stmt = $pdo->prepare($sqlInsert);

        return $stmt->execute([
            'nombre' => $alumno->nombre,
            'apellido' => $alumno->apellido,
            'cedula' => $alumno->cedula,
            'email' => $alumno->email,
            'fecha_nacimiento' => $alumno->fecha_nacimiento
        ]);
    }

    public function listarTodos(){
        $pdo = Conexion:: conectar();
        $sql = 'SELECT * FROM alumnos ORDER BY id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id){
        $pdo = Conexion::conectar();
        $sql = 'SELECT * FROM alumnos WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($fila) {
            $alumno = new Alumno();
            $alumno->id = $fila['id'];
            $alumno->nombre = $fila['nombre'];
            $alumno->apellido = $fila['apellido'];
            $alumno->email = $fila['email'];
            $alumno->fecha_nacimiento = $fila['fecha_nacimiento'];
            return $alumno;
        } else {
            return null;
        }
    }

    public function actualizar($alumno){
        $pdo = Conexion::conectar();
        $sqlUpdate = 'UPDATE "alumnos" SET "nombre" = :nombre, "apellido" = :apellido, 
                      "cedula" = :cedula, "email" = :email, "fecha_nacimiento" = :fecha_nacimiento 
                      WHERE "id" = :id';
        
        $stmt = $pdo->prepare($sqlUpdate);

        return $stmt->execute([
            'nombre' => $alumno->nombre,
            'apellido' => $alumno->apellido,
            'cedula' => $alumno->cedula,
            'email' => $alumno->email,
            'fecha_nacimiento' => $alumno->fecha_nacimiento,
            'id' => $alumno->id
        ]);
        return $stmt->rowCount(); 
    }

    public function eliminar($id){
        $pdo = Conexion::conectar();
        $sqlDelete = 'DELETE FROM "alumnos" WHERE "id" = :id';
        $stmt = $pdo->prepare($sqlDelete);
        return $stmt->execute(['id' => $id]);
    }
}
?>