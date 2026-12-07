<?php
require_once __DIR__ . '/../DAO/osDAO.php';

class osModel {
    private osDAO $dao;

    public function __construct() {
        $this->dao = new osDAO();
    }

    public function cadastrar(array $dados): bool {
        return $this->dao->inserir($dados);
    }

    public function buscarPorNumero(string $numeroOs): ?array {
        return $this->dao->buscarPorNumero($numeroOs);
    }

    public function atualizar(array $dados): bool {
        return $this->dao->atualizar($dados);
    }

    public function deletar(string $numeroOs): bool {
        return $this->dao->deletar($numeroOs);
    }
}