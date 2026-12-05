<?php
//Clase de conexion PDO.
class database{
    private $servidor = 'localhost';
    private $nameDataBase = 'db_libreria';
    private $user = 'root';
    private $password = 'root';
    
    public function getConexion(){

        $dns = "mysql:host=$this->servidor;dbname=$this->nameDataBase";
        $obPDO = new PDO($dns, $this->user, $this->password);
        return $obPDO;
    }
}
?>