<?php
require_once __DIR__ . '/../../core/Database.php';

/**
 * Classe base de todos os DAOs.
 * - Reaproveita a conexão única do Database::conectar()
 * - Aceita um PDO por parâmetro (útil para testes)
 * - Não captura PDOException: quem decide o que mostrar ao usuário é o Controller
 *   (ex.: 23505 = duplicado, 23503 = registro vinculado)
 */
abstract class baseDAO {
    protected PDO $conn;

    public function __construct(?PDO $conn = null) {
        $this->conn = $conn ?? Database::conectar();
    }

    /**
     * Executa $acao dentro de uma transação.
     * Se já houver transação aberta (ex.: aberta por outro DAO/Model), apenas participa dela.
     */
    public function transacao(callable $acao) {
        if ($this->conn->inTransaction()) {
            return $acao();
        }

        $this->conn->beginTransaction();
        try {
            $resultado = $acao();
            $this->conn->commit();
            return $resultado;
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    /** Converte bool PHP para literal aceito pelo PostgreSQL (evita problemas com PARAM_BOOL). */
    protected function pgBool(bool $valor): string {
        return $valor ? 'true' : 'false';
    }
}
