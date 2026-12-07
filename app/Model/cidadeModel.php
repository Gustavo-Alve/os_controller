<?php
require_once __DIR__ . '/../DAO/cidadeDAO.php';

class cidadeModel {
    private cidadeDAO $dao;

    public function __construct() {
        $this->dao = new cidadeDAO();
    }

    public function listarCidade(): array {
        return $this->dao->listar();
    }
}
