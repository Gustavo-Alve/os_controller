<?php
require_once __DIR__ . '/../../core/Permissao.php';
require_once __DIR__ . '/../Model/osModel.php';
require_once __DIR__ . '/../Model/historicoOsModel.php';

class osController
{
    private function exigirLeitura(): void
    {
        if (!Permissao::podeLer()) {
            header('Location: /os_controller/login');
            exit;
        }
    }

    private function exigirEscrita(): void
    {
        $this->exigirLeitura();

        if (!Permissao::podeEscrever()) {
            http_response_code(403);
            $mensagem = 'Seu perfil não possui permissão para alterar ordens de serviço.';
            exit;
        }
    }

    private function usuarioId(): int
    {
        return (int) ($_SESSION['usuario_id'] ?? 0);
    }

    private function loadDAO(): void
    {

    }

    public function index(): void
    {
        $this->exigirLeitura();
        $this->loadDAO();

        // TODO DAO: $ordens = $this->osDAO->listarComFiltros($_GET);
        $ordens = [];
        $filtros = [
            'numero' => trim((string) ($_GET['numero'] ?? '')),
            'status' => trim((string) ($_GET['status'] ?? '')),
        ];

        require __DIR__ . '/../Views/os/index.php';
    }

    public function criar(): void
    {
        $this->exigirEscrita();
        $this->loadDAO();

        // TODO DAO: carregar clientes e tipos de serviço ativos.
        $clientes = [];
        $tiposServico = [];
        $os = new osModel();

        require __DIR__ . '/../Views/os/formulario.php';
    }

    public function salvar(): void
    {
        $this->exigirEscrita();
        $this->loadDAO();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /os_controller/os/criar');
            exit;
        }

        $os = new osModel();
        $os->preencherDoFormulario($_POST);
        $erros = $os->validar();

        if ($erros) {
            // TODO DAO: recarregar listas para repopular os selects.
            $clientes = [];
            $tiposServico = [];
            require __DIR__ . '/../Views/os/formulario.php';
            return;
        }

        $os->usuarioAberturaId = $this->usuarioId();
    }

    public function visualizar(): void
    {
        $this->exigirLeitura();
        $this->loadDAO();

        $numeroOs = trim((string) ($_GET['numero'] ?? ''));
        if ($numeroOs === '') {
            header('Location: /os_controller/os');
            exit;
        }

        // TODO DAO: buscar OS, dados do cliente/tipo, técnicos e histórico.
        $os = null;
        $tecnicos = [];
        $historico = [];
    }

    public function editar(): void
    {
        $this->exigirEscrita();
        $this->loadDAO();

        $numeroOs = trim((string) ($_GET['numero'] ?? ''));
        if ($numeroOs === '') {
            header('Location: /os_controller/os');
            exit;
        }

        // TODO DAO: buscar OS e listas auxiliares.
        $os = null;
        $clientes = [];
        $tiposServico = [];
    }

    public function atualizar(): void
    {
        $this->exigirEscrita();
        $this->loadDAO();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /os_controller/os');
            exit;
        }

        $numeroOs = trim((string) ($_POST['numero_os'] ?? ''));
        if ($numeroOs === '') {
            header('Location: /os_controller/os');
            exit;
        }
    }

    public function mudarStatus(): void
    {
        $this->exigirEscrita();
        $this->loadDAO();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /os_controller/os');
            exit;
        }

        $numeroOs = trim((string) ($_POST['numero_os'] ?? ''));
        $novoStatus = trim((string) ($_POST['status'] ?? ''));

        if ($numeroOs === '' || !osModel::statusValido($novoStatus)) {
            http_response_code(400);
            $mensagem = 'Número da OS ou status inválido.';
            return;
        }
    }

    public function atribuirTecnico(): void
    {
        $this->exigirEscrita();
        $this->loadDAO();
    }

    public function removerTecnico(): void
    {
        $this->exigirEscrita();
        $this->loadDAO();
    }
}
