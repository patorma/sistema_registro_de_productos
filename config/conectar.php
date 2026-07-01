<?php
abstract class Conectar{

    private $conexion;
    private $host = 'localhost';

    private $dbname ='registro_productos_bodegas';
    private $username = 'postgres';
    private $password = 'a1b2c3d4e5';

    public function conectar(){

       try{
          // se define la conexión a nuestra bd
          $this->conexion = new PDO("pgsql:host=$this->host;dbname=$this->dbname",$this->username,$this->password);
          //transforma cualquier error de sql a excepcion de php
          $this->conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

       }catch (PDOException $e) {
        die("Error en la conexión: ". $e->getMessage());
     }

     return $this->conexion;
   
    }
    // se evita problemas de caracteres
   public function setNames(){
    return $this->conexion->query("SET NAMES 'utf8'");
   }
    
}