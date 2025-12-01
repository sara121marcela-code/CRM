<?php
class Usuario {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }

    // Crear nuevo usuario
    public function crear($nombre, $email, $password, $grupo_id) {
        try {
            $query = "INSERT INTO usuarios (nombre, email, password, grupo_id) VALUES (:nombre, :email, :password, :grupo_id)";
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':grupo_id', $grupo_id);

            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    // Obtener todos los usuarios
    public function obtenerTodos() {
        $query = "SELECT u.*, g.nombre as grupo_nombre 
            FROM usuarios u 
            LEFT JOIN grupos g ON u.grupo_id = g.id 
            ORDER BY u.fecha_creacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Obtener usuario por ID
    public function obtenerPorId($id) {
        $query = "SELECT u.*, g.nombre as grupo_nombre 
            FROM usuarios u 
            LEFT JOIN grupos g ON u.grupo_id = g.id 
            WHERE u.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Obtener usuario por email
    public function obtenerPorEmail($email) {
        $query = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // Actualizar usuario
    public function actualizar($id, $nombre, $email, $grupo_id, $activo) {
        try {
            $query = "UPDATE usuarios SET nombre = :nombre, email = :email, grupo_id = :grupo_id, activo = :activo WHERE id = :id";
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':grupo_id', $grupo_id);
            $stmt->bindParam(':activo', $activo);

            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    // Eliminar usuario
    public function eliminar($id) {
        try {
            $query = "DELETE FROM usuarios WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    // Verificar credenciales
    public function verificarCredenciales($email, $password) {
        
        $usuario = $this->obtenerPorEmail($email);
        // var_dump($password,$usuario["password"]);exit;
        // var_dump( $password == $usuario['password']);exit;
        if ($usuario && $password == $usuario['password']) {
            if ($usuario['activo'] == 1) {
                return $usuario;
            }
        }
        return false;
    }
}
?>
