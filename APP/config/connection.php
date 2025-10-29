<?php

    class Connection
    {
     public $host = 'localhost';
     public $port ="3306";
     public $dbname ='db_crud';
     public $user = 'root';
     public $password ='';
    /*  public $driver ='mysql'; */
     public $connect;

     public static function getConnection(){

        try {
            //code de connection de datos
            /* {connection->driver} */
            $connection = new Connection();
            $connection->connect = new PDO("mysql:host={$connection->host};port={$connection->port};
            dbname={$connection->dbname}", $connection->user, $connection->password);
            $connection->connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $connection->connect;
           /* echo "Connection success"; */
        } catch (PDOException $e) {
            //Mensaje de error;
            echo "Error: " . $e->getMessage();
        }
     }
    }
