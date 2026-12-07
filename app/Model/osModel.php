<?php
require_once __DIR__ . '/../../core/Database.php';

class osModel {
    private $conn;

    public function __construct() {
        $this->conn = Database::conectar();
    }

    public function cadastrar(array $dados): bool {
        $sql = "INSERT INTO os (
                    numero_os,
                    data_agendamento,
                    status,
                    observacoes,
                    tipo_servico_id,
                    usuario_abertura_id,
                    tecnico_id,
                    bairro_id
                ) VALUES (
                    :numero_os,
                    :data_agendamento,
                    :status,
                    :observacoes,
                    :tipo_servico_id,
                    :usuario_abertura_id,
                    :tecnico_id,
                    :bairro_id
                )";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':numero_os'           => $dados['numero_os'],
            ':data_agendamento'    => $dados['data_agendamento'],
            ':status'              => $dados['status'],
            ':observacoes'         => $dados['observacoes'],
            ':tipo_servico_id'     => $dados['tipo_servico_id'],
            ':usuario_abertura_id' => $dados['usuario_abertura_id'],
            ':tecnico_id'          => $dados['tecnico_id'],
            ':bairro_id'           => $dados['bairro_id'],
        ]);
    }

        public function buscarPorNumero(string $numeroOs): ?array {
        $sql = "SELECT o.*, b.cidade_id
                FROM os o
                LEFT JOIN bairros b ON b.id = o.bairro_id
                WHERE o.numero_os = :numero_os";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':numero_os' => $numeroOs]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }

    public function atualizar(array $dados): bool {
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

        return $stmt->execute([
            ':status'           => $dados['status'],
            ':status_conclusao' => $dados['status'],
            ':tipo_servico_id'  => $dados['tipo_servico_id'],
            ':tecnico_id'       => $dados['tecnico_id'],
            ':bairro_id'        => $dados['bairro_id'],
            ':data_agendamento' => $dados['data_agendamento'],
            ':observacoes'      => $dados['observacoes'],
            ':numero_os'        => $dados['numero_os'],
        ]);
    }

    public function deletar(string $numeroOs): bool {
        $sql = "DELETE FROM os WHERE numero_os = :numero_os";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':numero_os' => $numeroOs]);

        return $stmt->rowCount() > 0;
    }
}