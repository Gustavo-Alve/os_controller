<?php
require_once __DIR__ . '/../DAO/usuarioDAO.php';

class loginModel {
    private usuarioDAO $dao;

    public function __construct() {
        $this->dao = new usuarioDAO();
    }

    public function autenticar(string $usuario, string $senha): array|false {
        $dadosUsuario = $this->dao->buscarCredenciais($usuario);

        // Verifica se o usuário existe e se a senha digitada bate com o hash do banco
        if ($dadosUsuario && password_verify($senha, $dadosUsuario['senha'])) {
            // Remove o hash da senha antes de devolver para o Controller
            unset($dadosUsuario['senha']);
            return $dadosUsuario;
        }

        return false;
    }
}