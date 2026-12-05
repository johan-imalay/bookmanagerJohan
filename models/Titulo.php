<?php
//Clase con metodos CRUD para titulos.
class Titulo{
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function getAll(){
        $stmt = $this->db->prepare("SELECT t.*, p.nombre_pub FROM titulos t INNER JOIN publicadores p ON t.id_pub = p.id_pub");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id){
        $stmt = $this->db->prepare("SELECT * FROM titulos WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPublicadores(){
        $stmt = $this->db->prepare("SELECT * FROM publicadores");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($datos){
        if($datos['precio'] < 0){
            die("El precio no puede ser negativo");
        }
        if(empty(trim($datos['titulo']))){
            die("El título es obligatorio");
        }

        $stmt = $this->db->prepare("INSERT INTO titulos
            (
                id_titulo,
                titulo,
                tipo,
                id_pub,
                precio,
                avance,
                total_ventas,
                notas,
                fecha_pub,
                contrato
            )
            VALUES
            (
                :id_titulo,
                :titulo,
                :tipo,
                :id_pub,
                :precio,
                :avance,
                :total_ventas,
                :notas,
                :fecha_pub,
                :contrato
            )"
        );

        return $stmt->execute([
            ':id_titulo'   => $datos['id_titulo'],
            ':titulo'      => $datos['titulo'],
            ':tipo'        => $datos['tipo'],
            ':id_pub'      => $datos['id_pub'],
            ':precio'      => $datos['precio'],
            ':avance'      => $datos['avance'],
            ':total_ventas'=> $datos['total_ventas'],
            ':notas'       => $datos['notas'],
            ':fecha_pub'   => $datos['fecha_pub'],
            ':contrato'    => $datos['contrato']
        ]);
    }

    public function update($id, $datos){
        if($datos['precio'] < 0){
            die("El precio no puede ser negativo");
        }
        if(empty(trim($datos['titulo']))){
            die("El título es obligatorio");
        }
        
        $stmt = $this->db->prepare("UPDATE titulos SET
                titulo = :titulo,
                tipo = :tipo,
                id_pub = :id_pub,
                precio = :precio,
                avance = :avance,
                total_ventas = :total_ventas,
                notas = :notas,
                fecha_pub = :fecha_pub,
                contrato = :contrato

             WHERE id_titulo = :id"
        );

        return $stmt->execute([
            ':titulo'       => $datos['titulo'],
            ':tipo'         => $datos['tipo'],
            ':id_pub'       => $datos['id_pub'],
            ':precio'       => $datos['precio'],
            ':avance'       => $datos['avance'],
            ':total_ventas' => $datos['total_ventas'],
            ':notas'        => $datos['notas'],
            ':fecha_pub'    => $datos['fecha_pub'],
            ':contrato'     => $datos['contrato'],
            ':id'           => $id
        ]);
    }

    public function delete($id){
        $stmt = $this->db->prepare("DELETE FROM titulos WHERE id_titulo = :id");

        return $stmt->execute([':id' => $id]);
    }
}
?>