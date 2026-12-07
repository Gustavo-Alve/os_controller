<?php
require_once __DIR__ . '/baseDAO.php';

// Tabela: bairros
class bairroDAO extends baseDAO {

    public function listarPorCidade(int $cidadeId): array {
        $stmt = $this->conn->prepare(
            "SELECT id, nome FROM bairros WHERE cidade_id = :cidade_id ORDER BY nome ASC"
        );
        $stmt->bindValue(':cidade_id', $cidadeId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): array|false {
        $stmt = $this->conn->prepare("SELECT id, nome, cidade_id FROM bairros WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Lança PDOException 23503 se a cidade não existir. */
    public function inserir(string $nome, int $cidadeId): int {
        $stmt = $this->conn->prepare(
            "INSERT INTO bairros (nome, cidade_id) VALUES (:nome, :cidade_id) RETURNING id"
        );
        $stmt->execute([':nome' => $nome, ':cidade_id' => $cidadeId]);
        return (int) $stmt->fetchColumn();
    }
}
