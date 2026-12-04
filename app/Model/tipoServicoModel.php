<?php
require_once __DIR__ . '/../../core/Database.php';

class tipoServicoModel {
    private $conn;

    public function __construct() {
        // Use exatamente a mesma forma de conexão do seu loginModel.php
        $this->conn = Database::conectar();
    }

    public function listarAtivos() {
        $sql = "SELECT id, descricao FROM tipos_servico WHERE ativo = TRUE ORDER BY descricao ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}