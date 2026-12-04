<?php
require_once __DIR__ . '/../Model/usuarioModel.php';
require_once __DIR__ . '/../Model/tipoServicoModel.php';
require_once __DIR__ . '/../Model/cidadeModel.php';
require_once __DIR__ . '/../Model/osModel.php';

class osController {
    public function index() {
        // 1. Dados do usuário logado (antes de carregar a View!)
        $idUsuario     = (int) ($_SESSION['usuario_id'] ?? 0);
        $nomeUsuario   = $_SESSION['usuario_nome'] ?? 'Usuário';
        $tipoUsuario   = $_SESSION['tipo_usuario'] ?? 'reader';
        $inicialAvatar = strtoupper(mb_substr(trim($nomeUsuario), 0, 1));

        // 2. Dados dos selects
        $tipoServicoModel = new tipoServicoModel();
        $tiposServico     = $tipoServicoModel->listarAtivos();

        $cidadeModel = new cidadeModel();
        $cidades     = $cidadeModel->listarCidade();

        // 3. Carrega apenas a View de cadastro de OS
        require_once __DIR__ . '/../Views/osCadastro.php';
    }
}