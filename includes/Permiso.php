<?php
class Permiso {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }

    // Verificar si un usuario tiene un permiso específico
    public function usuarioTienePermiso($usuario_id, $nombre_permiso) {
        $query = "SELECT COUNT(*) as tiene_permiso FROM usuarios u
                  INNER JOIN grupo_permisos gp ON u.grupo_id = gp.grupo_id
                  INNER JOIN permisos p ON gp.permiso_id = p.id
                  WHERE u.id = :usuario_id AND p.nombre = :nombre_permiso";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->bindParam(':nombre_permiso', $nombre_permiso);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result['tiene_permiso'] > 0;
    }

    // Obtener todos los permisos
    public function obtenerTodos() {
        $query = "SELECT * FROM permisos ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>
