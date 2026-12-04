<?php
require_once __DIR__ . '/../../core/Database.php';

class cidadeModel {
    private $conn;

    public function __construct() {
        $this->conn = Database::conectar();
    }

    public function listarCidade() {
        $sql = "SELECT id, nome FROM cidades ORDER BY nome ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
