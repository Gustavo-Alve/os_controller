<?php
require_once __DIR__ . '/../DAO/usuarioDAO.php';

class usuarioModel {
    private usuarioDAO $dao;

    public function __construct() {
        $this->dao = new usuarioDAO();
    }

    // Verifica se o login já existe para evitar erro de chave UNIQUE no PostgreSQL
    public function usuarioExiste(string $usuario): bool {
        return $this->dao->existe($usuario);
    }

    // Gera o hash seguro da senha e salva. tipo_usuario assume o DEFAULT 'reader' do banco.
    public function cadastrar(string $nome, string $usuario, string $senha): bool {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        return $this->dao->inserir($nome, $usuario, $senhaHash) > 0;
    }

    public function buscarPorId(int $id): array|false {
        return $this->dao->buscarPorId($id);
    }
}