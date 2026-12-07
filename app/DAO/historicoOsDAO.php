<?php
require_once __DIR__ . '/baseDAO.php';
require_once __DIR__ . '/../Model/historicoOsModel.php';

// Tabela: historico_os (entidade: historicoOsModel)
class historicoOsDAO extends baseDAO {

    /** $acao deve ser uma das constantes historicoOsModel::ACAO_*. Retorna o id gerado. */
    public function registrar(string $osId, int $usuarioId, string $acao, ?string $descricao = null): int {
        if (!array_key_exists($acao, historicoOsModel::ROTULOS)) {
            throw new InvalidArgumentException("Ação de histórico inválida: {$acao}");
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO historico_os (os_id, usuario_id, acao, descricao)
             VALUES (:os_id, :usuario_id, :acao, :descricao) RETURNING id"
        );
        $stmt->execute([
            ':os_id'      => $osId,
            ':usuario_id' => $usuarioId,
            ':acao'       => $acao,
            ':descricao'  => $descricao,
        ]);
        return (int) $stmt->fetchColumn();
    }

    /** @return historicoOsModel[] do mais recente para o mais antigo */
    public function listarPorOs(string $osId): array {
        $stmt = $this->conn->prepare(
            "SELECT id, os_id, usuario_id, data_hora, acao, descricao
               FROM historico_os
              WHERE os_id = :os_id
           ORDER BY data_hora DESC, id DESC"
        );
        $stmt->execute([':os_id' => $osId]);

        return array_map(fn(array $l) => new historicoOsModel($l), $stmt->fetchAll());
    }
}
