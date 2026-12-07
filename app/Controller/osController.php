<?php
require_once __DIR__ . '/../Model/usuarioModel.php';
require_once __DIR__ . '/../Model/tipoServicoModel.php';
require_once __DIR__ . '/../Model/cidadeModel.php';
require_once __DIR__ . '/../Model/osModel.php';
require_once __DIR__ . '/../Model/tecnicoModel.php';
require_once __DIR__ . '/../Model/bairroModel.php';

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


        $tecnicoModel = new tecnicoModel();
        $tecnicos     = $tecnicoModel->listarTecnicos();
        // 3. Carrega apenas a View de cadastro de OS
        require_once __DIR__ . '/../Views/osCadastro.php';
    }
    
     public function listarBairros() {
        header('Content-Type: application/json; charset=utf-8');

        $cidadeId = filter_input(INPUT_GET, 'cidade_id', FILTER_VALIDATE_INT);

        if (!$cidadeId) {
            echo json_encode([]);
            exit;
        }

        $bairroModel = new bairroModel();
        $bairros     = $bairroModel->listarPorCidade($cidadeId);

        echo json_encode($bairros);
        exit;
    }

        public function salvar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /os_controller/os');
            exit;
        }

        // Coleta e trata os campos do formulário
        $numeroOs          = trim($_POST['numero_os'] ?? '');
        $status            = $_POST['status'] ?? 'aberta';
        $tipoServicoId     = filter_input(INPUT_POST, 'tipo_servico_id', FILTER_VALIDATE_INT);
        $bairroId          = filter_input(INPUT_POST, 'bairro_id', FILTER_VALIDATE_INT);
        $tecnicoId         = !empty($_POST['tecnico_id']) ? (int) $_POST['tecnico_id'] : null;
        $dataAgendamento   = !empty($_POST['data_agendamento']) ? $_POST['data_agendamento'] : null;
        $observacoes       = trim($_POST['observacoes'] ?? '');
        $observacoes       = $observacoes !== '' ? $observacoes : null;
        $usuarioAberturaId = (int) ($_SESSION['usuario_id'] ?? 0);

        // Validação básica
        $statusPermitidos = ['aberta', 'agendada', 'em_andamento'];
        if (
            $numeroOs === '' ||
            !$tipoServicoId ||
            !$bairroId ||
            !$usuarioAberturaId ||
            !in_array($status, $statusPermitidos, true)
        ) {
            $_SESSION['erro_os'] = 'Preencha todos os campos obrigatórios corretamente.';
            header('Location: /os_controller/os');
            exit;
        }

        try {
            $osModel = new osModel();
            $osModel->cadastrar([
                'numero_os'           => $numeroOs,
                'data_agendamento'    => $dataAgendamento,
                'status'              => $status,
                'observacoes'         => $observacoes,
                'tipo_servico_id'     => $tipoServicoId,
                'usuario_abertura_id' => $usuarioAberturaId,
                'tecnico_id'          => $tecnicoId,
                'bairro_id'           => $bairroId,
            ]);

            $_SESSION['sucesso_os'] = "OS #{$numeroOs} cadastrada com sucesso!";
        } catch (PDOException $e) {
            // Código 23505 no PostgreSQL = chave primária duplicada (numero_os já existe)
            if ($e->getCode() === '23505') {
                $_SESSION['erro_os'] = "Já existe uma OS cadastrada com o número {$numeroOs}.";
            } else {
                $_SESSION['erro_os'] = 'Erro ao cadastrar OS: ' . $e->getMessage();
            }
        }

        header('Location: /os_controller/os');
        exit;
    }

        public function editar() {
        $numeroOs = trim($_GET['numero_os'] ?? '');

        if ($numeroOs === '') {
            header('Location: /os_controller/home');
            exit;
        }

        $osModel = new osModel();
        $os      = $osModel->buscarPorNumero($numeroOs);

        if (!$os) {
            $msg = json_encode('OS não encontrada.', JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
            echo "<script>alert({$msg}); window.location.href = '/os_controller/home';</script>";
            exit;
        }

        // Dados do usuário para o header
        $nomeUsuario   = $_SESSION['usuario_nome'] ?? 'Usuário';
        $tipoUsuario   = $_SESSION['tipo_usuario'] ?? 'reader';
        $inicialAvatar = strtoupper(mb_substr(trim($nomeUsuario), 0, 1));

        // Listas para os selects
        $tiposServico = (new tipoServicoModel())->listarAtivos();
        $cidades      = (new cidadeModel())->listarCidade();
        $tecnicos     = (new tecnicoModel())->listarTecnicos();
        $bairros      = !empty($os['cidade_id'])
            ? (new bairroModel())->listarPorCidade((int) $os['cidade_id'])
            : [];

        require_once __DIR__ . '/../Views/osEditar.php';
    }

    public function atualizar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /os_controller/home');
            exit;
        }

        $numeroOs        = trim($_POST['numero_os'] ?? '');
        $status          = $_POST['status'] ?? 'aberta';
        $tipoServicoId   = filter_input(INPUT_POST, 'tipo_servico_id', FILTER_VALIDATE_INT);
        $bairroId        = filter_input(INPUT_POST, 'bairro_id', FILTER_VALIDATE_INT);
        $tecnicoId       = !empty($_POST['tecnico_id']) ? (int) $_POST['tecnico_id'] : null;
        $dataAgendamento = !empty($_POST['data_agendamento']) ? $_POST['data_agendamento'] : null;
        $observacoes     = trim($_POST['observacoes'] ?? '');
        $observacoes     = $observacoes !== '' ? $observacoes : null;

        $statusPermitidos = ['aberta', 'agendada', 'em_andamento', 'concluida', 'cancelada'];

        if (
            $numeroOs === '' ||
            !$tipoServicoId ||
            !$bairroId ||
            !in_array($status, $statusPermitidos, true)
        ) {
            $msg = json_encode('Erro: preencha todos os campos obrigatórios corretamente.', JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
            echo "<script>alert({$msg}); window.location.href = '/os_controller/os/editar?numero_os=" . urlencode($numeroOs) . "';</script>";
            exit;
        }

        try {
            $osModel = new osModel();
            $osModel->atualizar([
                'numero_os'        => $numeroOs,
                'status'           => $status,
                'tipo_servico_id'  => $tipoServicoId,
                'tecnico_id'       => $tecnicoId,
                'bairro_id'        => $bairroId,
                'data_agendamento' => $dataAgendamento,
                'observacoes'      => $observacoes,
            ]);

            $msg = json_encode("OS #{$numeroOs} atualizada com sucesso!", JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
            echo "<script>alert({$msg}); window.location.href = '/os_controller/home';</script>";
            exit;
        } catch (PDOException $e) {
            $msg = json_encode('Erro ao atualizar OS: ' . $e->getMessage(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
            echo "<script>alert({$msg}); window.location.href = '/os_controller/os/editar?numero_os=" . urlencode($numeroOs) . "';</script>";
            exit;
        }
    }

    public function deletar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /os_controller/home');
            exit;
        }

        $numeroOs = trim($_POST['numero_os'] ?? '');

        if ($numeroOs === '') {
            header('Location: /os_controller/home');
            exit;
        }

        try {
            $osModel  = new osModel();
            $deletado = $osModel->deletar($numeroOs);

            if ($deletado) {
                $msg = json_encode("OS #{$numeroOs} deletada com sucesso!", JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
            } else {
                $msg = json_encode("OS #{$numeroOs} não encontrada.", JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
            }

            echo "<script>alert({$msg}); window.location.href = '/os_controller/home';</script>";
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23503') {
                $erro = "Não é possível deletar a OS #{$numeroOs} porque ela possui registros vinculados (ex.: histórico).";
            } else {
                $erro = 'Erro ao deletar OS: ' . $e->getMessage();
            }

            $msg = json_encode($erro, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
            echo "<script>alert({$msg}); window.location.href = '/os_controller/home';</script>";
            exit;
        }
    }
}