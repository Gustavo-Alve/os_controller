<?php
require_once __DIR__ . '/baseDAO.php';

class osDAO extends baseDAO {

    /**
     * Lança PDOException:
     *  - 23505 número de OS já existe
     *  - 23503 tipo de serviço / usuário / técnico / bairro inexistente
     *  - 23514 status inválido (CHECK)
     */
    public function inserir(array $d): bool {
        $sql = "INSERT INTO os (
                    numero_os, data_agendamento, status, observacoes,
                    tipo_servico_id, usuario_abertura_id, tecnico_id, bairro_id
                ) VALUES (
                    :numero_os, :data_agendamento, :status, :observacoes,
                    :tipo_servico_id, :usuario_abertura_id, :tecnico_id, :bairro_id
                )";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':numero_os'           => $d['numero_os'],
            ':data_agendamento'    => $d['data_agendamento'] ?? null,
            ':status'              => $d['status'] ?? 'aberta',
            ':observacoes'         => $d['observacoes'] ?? null,
            ':tipo_servico_id'     => $d['tipo_servico_id'],
            ':usuario_abertura_id' => $d['usuario_abertura_id'],
            ':tecnico_id'          => $d['tecnico_id'] ?? null,
            ':bairro_id'           => $d['bairro_id'],
        ]);
    }

    public function existe(string $numeroOs): bool {
        $stmt = $this->conn->prepare("SELECT 1 FROM os WHERE numero_os = :numero_os");
        $stmt->execute([':numero_os' => $numeroOs]);
        return (bool) $stmt->fetchColumn();
    }

    /** Retorna a OS com cidade_id (via bairro) para preencher o formulário de edição. */
    public function buscarPorNumero(string $numeroOs): ?array {
        $stmt = $this->conn->prepare(
            "SELECT o.*, b.cidade_id
               FROM os o
               LEFT JOIN bairros b ON b.id = o.bairro_id
              WHERE o.numero_os = :numero_os"
        );
        $stmt->execute([':numero_os' => $numeroOs]);
        return $stmt->fetch() ?: null;
    }

    /** Atualiza a OS. data_conclusao é preenchida ao concluir e limpa ao reabrir. */
    public function atualizar(array $d): bool {
        $sql = "UPDATE os
                   SET status           = :status,
                       tipo_servico_id  = :tipo_servico_id,
                       tecnico_id       = :tecnico_id,
                       bairro_id        = :bairro_id,
                       data_agendamento = :data_agendamento,
                       observacoes      = :observacoes,
                       data_conclusao   = CASE
                                              WHEN :status_conclusao = 'concluida'
                                                  THEN COALESCE(data_conclusao, CURRENT_TIMESTAMP)
                                              ELSE NULL
                                          END
                 WHERE numero_os = :numero_os";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':status'           => $d['status'],
            ':status_conclusao' => $d['status'],
            ':tipo_servico_id'  => $d['tipo_servico_id'],
            ':tecnico_id'       => $d['tecnico_id'] ?? null,
            ':bairro_id'        => $d['bairro_id'],
            ':data_agendamento' => $d['data_agendamento'] ?? null,
            ':observacoes'      => $d['observacoes'] ?? null,
            ':numero_os'        => $d['numero_os'],
        ]);

        return $stmt->rowCount() > 0;
    }

    /** Lança PDOException 23503 se houver histórico/técnicos vinculados à OS. */
    public function deletar(string $numeroOs): bool {
        $stmt = $this->conn->prepare("DELETE FROM os WHERE numero_os = :numero_os");
        $stmt->execute([':numero_os' => $numeroOs]);
        return $stmt->rowCount() > 0;
    }

    /** Listagem da tela inicial (com joins de serviço, técnico, bairro e cidade). */
    public function listar(?string $status = null): array {
        $sql = "SELECT o.numero_os, o.status, o.data_abertura, o.data_agendamento, o.observacoes,
                       ts.descricao AS tipo_servico,
                       t.nome       AS tecnico,
                       b.nome       AS bairro,
                       c.nome       AS cidade,
                       c.uf         AS uf
                  FROM os o
            INNER JOIN tipos_servico ts ON ts.id = o.tipo_servico_id
             LEFT JOIN tecnicos t       ON t.id  = o.tecnico_id
             LEFT JOIN bairros b        ON b.id  = o.bairro_id
             LEFT JOIN cidades c        ON c.id  = b.cidade_id";

        $params = [];
        if (!empty($status)) {
            $sql .= " WHERE o.status = :status";
            $params[':status'] = $status;
        }
        $sql .= " ORDER BY o.data_abertura DESC, o.numero_os DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** ['aberta' => 3, 'concluida' => 1, ...] */
    public function contarPorStatus(): array {
        $stmt = $this->conn->query("SELECT status, COUNT(*) AS total FROM os GROUP BY status");
        $mapa = [];
        foreach ($stmt->fetchAll() as $linha) {
            $mapa[$linha['status']] = (int) $linha['total'];
        }
        return $mapa;
    }
}
