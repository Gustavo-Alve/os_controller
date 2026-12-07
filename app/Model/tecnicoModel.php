<?php
require_once __DIR__ . '/../DAO/tecnicoDAO.php';

class tecnicoModel {
    private tecnicoDAO $dao;

    public function __construct() {
        $this->dao = new tecnicoDAO();
    }

    public function listarTecnicos(): array {
        return $this->dao->listarTodos();
    }
}