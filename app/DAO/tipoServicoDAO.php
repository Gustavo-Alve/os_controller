<?php
require_once __DIR__ . '/baseDAO.php';

// Tabela: tipos_servico
class tipoServicoDAO extends baseDAO {

    public function listarAtivos(): array {
        $stmt = $this->conn->query(
            "SELECT id, descricao FROM tipos_servico WHERE ativo = TRUE ORDER BY descricao ASC"
        );
        return $stmt->fetchAll();
    }

    public function listarTodos(): array {
        $stmt = $this->conn->query("SELECT id, descricao, ativo FROM tipos_servico ORDER BY descricao ASC");
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): array|false {
        $stmt = $this->conn->prepare("SELECT id, descricao, ativo FROM tipos_servico WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function inserir(string $descricao, bool $ativo = true): int {
        $stmt = $this->conn->prepare(
            "INSERT INTO tipos_servico (descricao, ativo) VALUES (:descricao, :ativo) RETURNING id"
        );
        $stmt->execute([':descricao' => $descricao, ':ativo' => $this->pgBool($ativo)]);
        return (int) $stmt->fetchColumn();
    }

    public function definirAtivo(int $id, bool $ativo): bool {
        $stmt = $this->conn->prepare("UPDATE tipos_servico SET ativo = :ativo WHERE id = :id");
        $stmt->execute([':ativo' => $this->pgBool($ativo), ':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
