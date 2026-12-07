<?php
$dataAgendamentoVal = !empty($os['data_agendamento'])
    ? date('Y-m-d', strtotime($os['data_agendamento']))
    : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar OS #<?= htmlspecialchars($os['numero_os']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/os_controller/public/assets/css/home.css">
    <link rel="stylesheet" href="/os_controller/public/assets/css/osCadastro.css">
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
            <a href="/os_controller/home">Home</a>
            <a href="/os_controller/os">Cadastrar OS</a>
        </nav>
    </header>

    <main class="content-area">
        <section class="os-form-container">
            <div class="os-form-header">
                <h2><i class="fa-solid fa-pen-to-square"></i> Editar OS #<?= htmlspecialchars($os['numero_os']) ?></h2>
                <p>Atualize os dados da ordem de serviço abaixo.</p>
            </div>

            <form action="/os_controller/os/atualizar" method="POST" class="os-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="numero_os">Número da OS</label>
                        <input
                            type="text"
                            id="numero_os"
                            name="numero_os"
                            value="<?= htmlspecialchars($os['numero_os']) ?>"
                            readonly
                        >
                    </div>

                    <div class="form-group">
                        <label for="status">Status <span class="required">*</span></label>
                        <select id="status" name="status" required>
                            <option value="aberta"       <?= $os['status'] === 'aberta'       ? 'selected' : '' ?>>Aberta</option>
                            <option value="agendada"     <?= $os['status'] === 'agendada'     ? 'selected' : '' ?>>Agendada</option>
                            <option value="em_andamento" <?= $os['status'] === 'em_andamento' ? 'selected' : '' ?>>Em andamento</option>
                            <option value="concluida"    <?= $os['status'] === 'concluida'    ? 'selected' : '' ?>>Concluída</option>
                            <option value="cancelada"    <?= $os['status'] === 'cancelada'    ? 'selected' : '' ?>>Cancelada</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tipo_servico_id">Tipo de Serviço <span class="required">*</span></label>
                        <select id="tipo_servico_id" name="tipo_servico_id" required>
                            <option value="" disabled>Selecione um tipo de serviço</option>
                            <?php foreach ($tiposServico as $tipo): ?>
                                <option
                                    value="<?= htmlspecialchars($tipo['id']) ?>"
                                    <?= (int) $os['tipo_servico_id'] === (int) $tipo['id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($tipo['descricao']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="data_agendamento">Data de Agendamento</label>
                        <input
                            type="date"
                            id="data_agendamento"
                            name="data_agendamento"
                            value="<?= htmlspecialchars($dataAgendamentoVal) ?>"
                        >
                    </div>
                </div>

                <div class="form-row form-row-3">
                    <div class="form-group">
                        <label for="tecnico_id">Técnico</label>
                        <select id="tecnico_id" name="tecnico_id">
                            <option value="">Selecione um técnico</option>
                            <?php foreach ($tecnicos as $tecnico): ?>
                                <option
                                    value="<?= htmlspecialchars($tecnico['id']) ?>"
                                    <?= (int) ($os['tecnico_id'] ?? 0) === (int) $tecnico['id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($tecnico['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="cidade_id">Cidade <span class="required">*</span></label>
                        <select id="cidade_id" name="cidade_id" required>
                            <option value="" disabled>Selecione uma cidade</option>
                            <?php foreach ($cidades as $cidade): ?>
                                <option
                                    value="<?= htmlspecialchars($cidade['id']) ?>"
                                    <?= (int) ($os['cidade_id'] ?? 0) === (int) $cidade['id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($cidade['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="bairro_id">Bairro <span class="required">*</span></label>
                        <select id="bairro_id" name="bairro_id" required>
                            <option value="" disabled>Selecione um bairro</option>
                            <?php foreach ($bairros as $bairro): ?>
                                <option
                                    value="<?= htmlspecialchars($bairro['id']) ?>"
                                    <?= (int) ($os['bairro_id'] ?? 0) === (int) $bairro['id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($bairro['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="observacoes">Observações</label>
                    <textarea
                        id="observacoes"
                        name="observacoes"
                        rows="4"
                        placeholder="Descreva detalhes do serviço, equipamentos ou informações adicionais..."
                    ><?= htmlspecialchars($os['observacoes'] ?? '') ?></textarea>
                </div>

                <div class="form-actions">
                    <a href="/os_controller/home" class="btn btn-secondary" style="text-decoration: none;">
                        <i class="fa-solid fa-arrow-left"></i> Voltar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Salvar Alterações
                    </button>
                </div>
            </form>
        </section>
    </main>

    <script src="/os_controller/public/assets/js/inatividade.js"></script>
    <script src="/os_controller/public/assets/js/bairro.js"></script>
    <script src="/os_controller/public/assets/js/dropdown.js"></script>
</body>
</html>