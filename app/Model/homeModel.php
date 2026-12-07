<?php
require_once __DIR__ . '/../../core/Database.php';

class homeModel {
    private $conn;

    public function __construct() {
        $this->conn = Database::conectar();
    }

    public function listarOs(?string $status = null): array {
        $sql = "SELECT
                    o.numero_os,
                    o.status,
                    o.data_abertura,
                    o.data_agendamento,
                    o.observacoes,
                    ts.descricao AS tipo_servico,
                    t.nome       AS tecnico,
                    b.nome       AS bairro,
                    c.nome       AS cidade,
                    c.uf         AS uf
                FROM os o
                INNER JOIN tipos_servico ts ON ts.id = o.tipo_servico_id
                LEFT  JOIN tecnicos t       ON t.id  = o.tecnico_id
                LEFT  JOIN bairros b        ON b.id  = o.bairro_id
                LEFT  JOIN cidades c        ON c.id  = b.cidade_id";

        $params = [];

        if (!empty($status)) {
            $sql .= " WHERE o.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY o.data_abertura DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}