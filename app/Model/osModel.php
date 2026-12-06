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
}