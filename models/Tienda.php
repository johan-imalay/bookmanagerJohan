<?php
//Clase con metodos CRUD para tiendas.
class Tienda{
    private $db;
    private $id_tienda;
    private $nombre_tienda;
    private $direcc_tienda;
    private $ciudad;
    private $estado;
    private $pais;
    private $cod_postal;
    private $terminos;

    public function __construct($libreria){
        $this->db = $libreria;        
    }

    public function getAll(){
        
        $stmt = $this->db->prepare("SELECT * FROM tiendas");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id){

    $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE id_tienda = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute([':id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($datos){
        $stmt = $this->db->prepare("INSERT INTO tiendas
         (
            id_tienda,
            nombre_tienda,
            direcc_tienda,
            ciudad,
            estado,
            pais,
            cod_postal,
            terminos
         )
         VALUES
         (
            :id_tienda,
            :nombre_tienda,
            :direcc_tienda,
            :ciudad,
            :estado,
            :pais,
            :cod_postal,
            :terminos
         )"
        );
        return $stmt->execute([
        ':id_tienda'     => $datos['id_tienda'],
        ':nombre_tienda' => $datos['nombre_tienda'],
        ':direcc_tienda' => $datos['direcc_tienda'],
        ':ciudad'        => $datos['ciudad'],
        ':estado'        => $datos['estado'],
        ':pais'          => $datos['pais'],
        ':cod_postal'    => $datos['cod_postal'],
        ':terminos'      => $datos['terminos']
        ]);
    }

    public function update($id, $datos){
        
        $stmt = $this->db->prepare( "UPDATE tiendas
            SET nombre_tienda = :nombre_tienda,
             direcc_tienda = :direcc_tienda,
             ciudad = :ciudad,
             estado = :estado,
             pais = :pais,
             cod_postal = :cod_postal,
             terminos = :terminos
            WHERE id_tienda = :id"
        );
        return $stmt->execute([
            ':nombre_tienda' => $datos['nombre_tienda'],
            ':direcc_tienda' => $datos['direcc_tienda'],
            ':ciudad'        => $datos['ciudad'],
            ':estado'        => $datos['estado'],
            ':pais'          => $datos['pais'],
            ':cod_postal'    => $datos['cod_postal'],
            ':terminos'      => $datos['terminos'],
            ':id'            => $id
        ]);
    }
    
    public function delete($id){
        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id_tienda = :id");
        
        return $stmt->execute([':id' => $id]);
    }

}
?>