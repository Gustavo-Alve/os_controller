<?php
require_once __DIR__ . '/baseDAO.php';

// Tabela: cidades
class cidadeDAO extends baseDAO {

    public function listar(): array {
        $stmt = $this->conn->query("SELECT id, nome, uf FROM cidades ORDER BY nome ASC, uf ASC");
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): array|false {
        $stmt = $this->conn->prepare("SELECT id, nome, uf FROM cidades WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Lança PDOException 23505 se (nome, uf) já existir. */
    public function inserir(string $nome, string $uf): int {
        $stmt = $this->conn->prepare("INSERT INTO cidades (nome, uf) VALUES (:nome, :uf) RETURNING id");
        $stmt->execute([':nome' => $nome, ':uf' => strtoupper($uf)]);
        return (int) $stmt->fetchColumn();
    }
}
