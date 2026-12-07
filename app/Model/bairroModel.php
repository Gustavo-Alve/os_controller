<?php
require_once __DIR__ . '/../DAO/bairroDAO.php';

class bairroModel {
    private bairroDAO $dao;

    public function __construct() {
        $this->dao = new bairroDAO();
    }

    public function listarPorCidade(int $cidadeId): array {
        return $this->dao->listarPorCidade($cidadeId);
    }
}