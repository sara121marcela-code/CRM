<?php
class Grupo {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }

    // Obtener todos los grupos
    public function obtenerTodos() {
        $query = "SELECT * FROM grupos ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Obtener grupo por ID
    public function obtenerPorId($id) {
        $query = "SELECT * FROM grupos WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Obtener permisos de un grupo
    public function obtenerPermisos($grupo_id) {
        $query = "SELECT p.* FROM permisos p 
                  INNER JOIN grupo_permisos gp ON p.id = gp.permiso_id 
                  WHERE gp.grupo_id = :grupo_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':grupo_id', $grupo_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>
