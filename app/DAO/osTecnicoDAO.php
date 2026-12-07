<?php
require_once __DIR__ . '/baseDAO.php';

// Tabela: os_tecnico (vários técnicos por OS, com um responsável)
class osTecnicoDAO extends baseDAO {

    /**
     * Vincula um técnico à OS. Se $responsavel = true, os demais deixam de ser responsáveis.
     * Lança PDOException 23505 se o técnico já estiver vinculado.
     */
    public function vincular(string $osId, int $tecnicoId, bool $responsavel = false): int {
        return $this->transacao(function () use ($osId, $tecnicoId, $responsavel) {
            if ($responsavel) {
                $this->limparResponsavel($osId);
            }

            $stmt = $this->conn->prepare(
                "INSERT INTO os_tecnico (os_id, tecnico_id, responsavel)
                 VALUES (:os_id, :tecnico_id, :responsavel) RETURNING id"
            );
            $stmt->execute([
                ':os_id'       => $osId,
                ':tecnico_id'  => $tecnicoId,
                ':responsavel' => $this->pgBool($responsavel),
            ]);
            return (int) $stmt->fetchColumn();
        });
    }

    public function desvincular(string $osId, int $tecnicoId): bool {
        $stmt = $this->conn->prepare("DELETE FROM os_tecnico WHERE os_id = :os_id AND tecnico_id = :tecnico_id");
        $stmt->execute([':os_id' => $osId, ':tecnico_id' => $tecnicoId]);
        return $stmt->rowCount() > 0;
    }

    /** Torna $tecnicoId o único responsável. Exige que ele já esteja vinculado. */
    public function definirResponsavel(string $osId, int $tecnicoId): bool {
        return $this->transacao(function () use ($osId, $tecnicoId) {
            $this->limparResponsavel($osId);

            $stmt = $this->conn->prepare(
                "UPDATE os_tecnico SET responsavel = TRUE WHERE os_id = :os_id AND tecnico_id = :tecnico_id"
            );
            $stmt->execute([':os_id' => $osId, ':tecnico_id' => $tecnicoId]);

            if ($stmt->rowCount() === 0) {
                throw new RuntimeException("Técnico {$tecnicoId} não está vinculado à OS {$osId}.");
            }
            return true;
        });
    }

    public function listarPorOs(string $osId): array {
        $stmt = $this->conn->prepare(
            "SELECT ot.id, ot.tecnico_id, t.nome, ot.responsavel
               FROM os_tecnico ot
         INNER JOIN tecnicos t ON t.id = ot.tecnico_id
              WHERE ot.os_id = :os_id
           ORDER BY ot.responsavel DESC, t.nome ASC"
        );
        $stmt->execute([':os_id' => $osId]);
        return $stmt->fetchAll();
    }

    private function limparResponsavel(string $osId): void {
        $stmt = $this->conn->prepare("UPDATE os_tecnico SET responsavel = FALSE WHERE os_id = :os_id");
        $stmt->execute([':os_id' => $osId]);
    }
}
