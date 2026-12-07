<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>osController</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/os_controller/public/assets/css/home.css">
    <link rel="stylesheet" href="/os_controller/public/assets/css/osLista.css">
</head>
<body>

    <header class="main-header">
        <div class="top-bar">
            <div class="header-spacer"></div>
            <div class="brand">
                <div class="logo-os">
                    <img src="/os_controller/public/assets/imgs/logo_sem_fundo.png" alt="panda">
                    <span>OS-Controller</span>
                </div>
            </div>

            <div class="user-actions">
                <div class="user-dropdown" id="userDropdown">
                    <button type="button" class="user-btn" id="userDropdownBtn">
                        <span class="avatar"><?= htmlspecialchars($inicialAvatar ?? 'U') ?></span>
                        <span class="user-name"><?= htmlspecialchars($nomeUsuario ?? 'Utilizador') ?></span>
                        <span class="arrow">▼</span>
                    </button>

                    <div class="dropdown-menu" id="dropdownMenu">
                        <div class="dropdown-header">
                            <small>Perfil: <strong><?= htmlspecialchars($tipoUsuario ?? 'reader') ?></strong></small>
                        </div>
                        <hr>
                    </div>
                </div>

                <div class="btn-sair">
                    <a href="/os_controller/login/sair" class="drowpdown-item sair">
                        <button>SAIR</button>
                    </a>
                </div>
            </div>
        </div>

        <nav class="nav-tabs">
            <a href="/os_controller/home" class="active">Home</a>
            <a href="/os_controller/os" class="active">Cadastrar OS</a>
        </nav>
    </header>

    <main class="content-area">
        <?php
        $statusLabels = [
            'aberta'       => 'Aberta',
            'agendada'     => 'Agendada',
            'em_andamento' => 'Em andamento',
            'concluida'    => 'Concluída',
            'cancelada'    => 'Cancelada',
        ];
        ?>

        <section class="os-list-container">
            <div class="os-list-header">
                <h2><i class="fa-solid fa-clipboard-list"></i> Ordens de Serviço</h2>

                <div class="os-list-actions">
                    <form action="/os_controller/home" method="GET" class="filtro-form">
                        <label for="filtro_status">
                            <i class="fa-solid fa-filter"></i> Status:
                        </label>
                        <select id="filtro_status" name="status" onchange="this.form.submit()">
                            <option value="" <?= ($statusFiltro ?? '') === '' ? 'selected' : '' ?>>Todos</option>
                            <?php foreach ($statusLabels as $valor => $label): ?>
                                <option
                                    value="<?= htmlspecialchars($valor) ?>"
                                    <?= ($statusFiltro ?? '') === $valor ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>

                    <a href="/os_controller/os" class="btn-nova-os">
                        <i class="fa-solid fa-plus"></i> Nova OS
                    </a>
                </div>
            </div>

            <?php if (empty($listaOs)): ?>
                <p class="empty-msg">
                    <?= !empty($statusFiltro)
                        ? 'Nenhuma ordem de serviço encontrada com esse status.'
                        : 'Nenhuma ordem de serviço cadastrada até o momento.' ?>
                </p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="os-table">
                        <thead>
                            <tr>
                                <th>Nº OS</th>
                                <th>Status</th>
                                <th>Tipo de Serviço</th>
                                <th>Técnico</th>
                                <th>Cidade / Bairro</th>
                                <th>Abertura</th>
                                <th>Agendamento</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($listaOs as $os): ?>
                                <?php
                                    $statusKey   = $os['status'] ?? 'aberta';
                                    $statusTexto = $statusLabels[$statusKey] ?? $statusKey;
                                    $abertura    = !empty($os['data_abertura'])
                                        ? date('d/m/Y H:i', strtotime($os['data_abertura']))
                                        : '-';
                                    $agendamento = !empty($os['data_agendamento'])
                                        ? date('d/m/Y', strtotime($os['data_agendamento']))
                                        : '-';
                                    $local = trim(($os['cidade'] ?? '') . (!empty($os['bairro']) ? ' - ' . $os['bairro'] : ''));
                                ?>
                                <tr>
                                    <td><strong>#<?= htmlspecialchars($os['numero_os']) ?></strong></td>
                                    <td>
                                        <span class="status-badge status-<?= htmlspecialchars($statusKey) ?>">
                                            <?= htmlspecialchars($statusTexto) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($os['tipo_servico'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($os['tecnico'] ?? 'Não atribuído') ?></td>
                                    <td><?= htmlspecialchars($local !== '' ? $local : '-') ?></td>
                                    <td><?= htmlspecialchars($abertura) ?></td>
                                    <td><?= htmlspecialchars($agendamento) ?></td>
                                    <td class="acoes-cell">
                                        <a
                                            href="/os_controller/os/editar?numero_os=<?= urlencode($os['numero_os']) ?>"
                                            class="btn-acao btn-editar"
                                            title="Editar OS"
                                        >
                                            <i class="fa-solid fa-pen-to-square"></i> Editar
                                        </a>

                                        <form
                                            action="/os_controller/os/deletar"
                                            method="POST"
                                            class="form-deletar"
                                            onsubmit="return confirm('Tem certeza que deseja deletar a OS #<?= htmlspecialchars($os['numero_os'], ENT_QUOTES) ?>?');"
                                        >
                                            <input type="hidden" name="numero_os" value="<?= htmlspecialchars($os['numero_os']) ?>">
                                            <button type="submit" class="btn-acao btn-deletar" title="Deletar OS">
                                                <i class="fa-solid fa-trash"></i> Deletar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script src="/os_controller/public/assets/js/inatividade.js"></script>
    <script src="/os_controller/public/assets/js/dropdown.js"></script>
</body>
</html>