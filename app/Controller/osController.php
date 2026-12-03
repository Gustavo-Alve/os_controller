<?php
require_once __DIR__ . '/../Model/loginModel.php';
require_once __DIR__ . '/../Model/usuarioModel.php';
class osController {
    public function index() {
        require_once __DIR__ . '/../Views/osCadastro.php';
        
        $model = new usuarioModel();
        $dadosUsuario = $model->buscarPorId((int) $_SESSION['usuario_id']);
    
        // Captura os dados salvos no loginController para exibir na View
        $nomeUsuario = $_SESSION['usuario_nome'] ?? 'Usuário';
        $tipoUsuario = $_SESSION['tipo_usuario'] ?? 'reader';
        $inicialAvatar = strtoupper(mb_substr(trim($nomeUsuario), 0, 1));
    
        require_once __DIR__ . '/../Views/home.php';
    }

} 