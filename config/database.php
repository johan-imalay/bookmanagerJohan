<?php
//Clase de conexion PDO.
class database{
    private $servidor = 'sql104.infinityfree.com';
    private $nameDataBase = 'if0_43616909_db_libreria';
    private $user = 'if0_43616909';
    private $password = 'Gcm1iA9rf8m44V';
    
    public function getConexion(){

        $dns = "mysql:host=$this->servidor;dbname=$this->nameDataBase";
        $obPDO = new PDO($dns, $this->user, $this->password);
        return $obPDO;
    }
}
?>
