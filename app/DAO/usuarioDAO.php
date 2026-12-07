<?php
require_once __DIR__ . '/baseDAO.php';

// Tabela: usuarios
class usuarioDAO extends baseDAO {

    public function existe(string $usuario): bool {
        $stmt = $this->conn->prepare("SELECT 1 FROM usuarios WHERE usuario = :usuario LIMIT 1");
        $stmt->execute([':usuario' => $usuario]);
        return (bool) $stmt->fetchColumn();
    }

    /** Insere já com o hash da senha. Se $tipo for null, vale o DEFAULT 'reader' do banco. */
    public function inserir(string $nome, string $usuario, string $senhaHash, ?string $tipo = null): int {
        if ($tipo === null) {
            $sql    = "INSERT INTO usuarios (nome, usuario, senha) VALUES (:nome, :usuario, :senha) RETURNING id";
            $params = [':nome' => $nome, ':usuario' => $usuario, ':senha' => $senhaHash];
        } else {
            $sql    = "INSERT INTO usuarios (nome, usuario, senha, tipo_usuario)
                       VALUES (:nome, :usuario, :senha, :tipo) RETURNING id";
            $params = [':nome' => $nome, ':usuario' => $usuario, ':senha' => $senhaHash, ':tipo' => $tipo];
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /** Sem o hash da senha. */
    public function buscarPorId(int $id): array|false {
        $stmt = $this->conn->prepare(
            "SELECT id, nome, usuario, tipo_usuario, criado_em FROM usuarios WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** COM o hash da senha: uso exclusivo da autenticação. */
    public function buscarCredenciais(string $usuario): array|false {
        $stmt = $this->conn->prepare(
            "SELECT id, nome, usuario, senha, tipo_usuario FROM usuarios WHERE usuario = :usuario LIMIT 1"
        );
        $stmt->execute([':usuario' => $usuario]);
        return $stmt->fetch();
    }

    public function atualizarTipo(int $id, string $tipo): bool {
        $stmt = $this->conn->prepare("UPDATE usuarios SET tipo_usuario = :tipo WHERE id = :id");
        $stmt->execute([':tipo' => $tipo, ':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function atualizarSenha(int $id, string $senhaHash): bool {
        $stmt = $this->conn->prepare("UPDATE usuarios SET senha = :senha WHERE id = :id");
        $stmt->execute([':senha' => $senhaHash, ':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
