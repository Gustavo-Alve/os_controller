<?php
require_once __DIR__ . '/../DAO/osDAO.php';

class homeModel {
    private osDAO $dao;

    public function __construct() {
        $this->dao = new osDAO();
    }

    public function listarOs(?string $status = null): array {
        return $this->dao->listar($status);
    }
}
