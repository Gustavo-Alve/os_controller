<?php
require_once __DIR__ . '/../../core/Database.php';

class tecnicoModel {
    private $conn;

    public function __construct() {
        $this->conn = Database::conectar();
    }

    public function listarTecnicos() {
        $sql = "SELECT id, nome FROM tecnicos ORDER BY nome ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}