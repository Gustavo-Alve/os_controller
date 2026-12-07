<?php
require_once __DIR__ . '/../DAO/tipoServicoDAO.php';

class tipoServicoModel {
    private tipoServicoDAO $dao;

    public function __construct() {
        $this->dao = new tipoServicoDAO();
    }

    public function listarAtivos(): array {
        return $this->dao->listarAtivos();
    }
}