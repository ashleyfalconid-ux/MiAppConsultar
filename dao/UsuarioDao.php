<?php

require_once 'config/conexion.php';
require_once 'modelo/Usuario.php';

class UsuarioDao {
    public function autenticar($usuario, $clave) {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :usuario AND clave = :clave");
        $stmt->execute(['usuario' => $usuario, 'clave' => $clave]);


        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($fila) {
            $user = new Usuario();
            $user->id = $fila['id'];
            $user->usuario = $fila['usuario'];
            $user->clave = $fila['clave'];
            return $user;
        } else {
            return null;
        }
       }
}
    

?>