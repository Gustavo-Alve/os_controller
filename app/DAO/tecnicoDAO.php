<?php
require_once __DIR__ . '/baseDAO.php';

// Tabela: tecnicos
class tecnicoDAO extends baseDAO {

    public function listarTodos(): array {
        $stmt = $this->conn->query("SELECT id, nome, ativo FROM tecnicos ORDER BY nome ASC");
        return $stmt->fetchAll();
    }

    public function listarAtivos(): array {
        $stmt = $this->conn->query("SELECT id, nome FROM tecnicos WHERE ativo = TRUE ORDER BY nome ASC");
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): array|false {
        $stmt = $this->conn->prepare("SELECT id, nome, ativo FROM tecnicos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function inserir(string $nome, bool $ativo = true): int {
        $stmt = $this->conn->prepare("INSERT INTO tecnicos (nome, ativo) VALUES (:nome, :ativo) RETURNING id");
        $stmt->execute([':nome' => $nome, ':ativo' => $this->pgBool($ativo)]);
        return (int) $stmt->fetchColumn();
    }

    public function definirAtivo(int $id, bool $ativo): bool {
        $stmt = $this->conn->prepare("UPDATE tecnicos SET ativo = :ativo WHERE id = :id");
        $stmt->execute([':ativo' => $this->pgBool($ativo), ':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
