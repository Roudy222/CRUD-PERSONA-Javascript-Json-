<?php
require_once "../config/connection.php"; // llamar la conexion para usae el modelo
    class Persona extends Connection
    {
     public static function mostrarDatos()
     {
           try {
           $sql = "SELECT * FROM persona";
            $stmt = Connection::getConnection()->prepare($sql);
            $stmt ->execute();
            $result = $stmt->fetchAll();
            /*  echo "Connection success";  */
           return $result;
        } catch (PDOException $th) {
            //mensaje;
            echo $th->getMessage();
        }

     }

     // function de referencia de mostrar datos de personas
     public static function obtenerDatoId($id){
        try {
            //code...
            $sql = " SELECT * FROM persona WHERE id = :id";
            $stmt = Connection::getConnection()->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result;
        } catch (PDOException $th) {
            //Mensaje;
            echo $th->getMessage();
            return null;
        }

     }
      public static function guardarDato($data){
        try {
            
            $sql ="INSERT INTO persona (nombres,email,edad) VALUES (:nombres, :email, :edad)";
            $stmt = Connection::getConnection()->prepare($sql);
            $stmt->bindParam(':nombres', $data['nombres']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':edad', $data['edad']);
            $stmt->execute();
            return true;
        } catch (PDOException $th) {
            echo $th->getMessage();
        }
      }
      
      public static function actualizarDato($data){
        try {
            
            $sql ="UPDATE  persona SET  nombres = :nombres, email = :email, edad = :edad WHERE  id = :id";
            $stmt = Connection::getConnection()->prepare($sql);
            $stmt->bindParam(':nombres', $data['nombres']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':edad', $data['edad']);
            $stmt->bindParam(':id', $data['id']);
            $stmt->execute();
            return true;
        } catch (PDOException $th) {
            echo $th->getMessage();
        }
      }
      public static function eliminarDato($id)
      {
        try {
            $sql = "DELETE FROM persona WHERE id = :id";
            $stmt = Connection::getConnection()->prepare($sql);
            $stmt->bindParam('id', $id);
            $stmt->execute();
            return true;
        } catch (PDOException $th) {
            echo $th->getMessage();
        }

      }
    }persona::mostrarDatos();
    
?>