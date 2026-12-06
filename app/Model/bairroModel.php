<?php
require_once __DIR__ . '/../../core/Database.php';

class bairroModel {
    private $conn;

    public function __construct() {
        $this->conn = Database::conectar();
    }

    public function listarPorCidade(int $cidadeId): array {
        $sql = "SELECT id, nome
                FROM bairros
                WHERE cidade_id = :cidade_id
                ORDER BY nome ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':cidade_id', $cidadeId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}