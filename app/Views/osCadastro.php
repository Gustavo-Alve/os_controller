<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>osController</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/os_controller/public/assets/css/home.css">
    <link rel="stylesheet" href="/os_controller/public/assets/css/osCadastro.css">
</head>
<body>

<!--HEADER -->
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
                    <a href="/os_controller/login/sair"class="drowpdown-item sair">
                        <button>SAIR</button>
                    </a>
                </div>
            </div>
        </div>

        <nav class="nav-tabs">
           <a href="/os_controller/home" class="active">Home</a>
           <a href="" class="active">Verificar Status</a>
           <a href="/os_controller/os" class="active">Cadastrar OS</a>
        </nav>
    </header>
<!--HEADER -->



<main class="content-area">
<section class="os-form-container">
    <div class="os-form-header">
        <h2><i class="fa-solid fa-file-circle-plus"></i> Nova Ordem de Serviço</h2>
        <p>Preencha os dados abaixo para cadastrar uma nova OS.</p>
    </div>

    <form action="/os_controller/os/salvar" method="POST" class="os-form">
        <div class="form-row">
            <div class="form-group">
                <label for="numero_os">Número da OS <span class="required">*</span></label>
                <input type="text" id="numero_os" name="numero_os" maxlength="20" placeholder="Ex: 1234" required>
            </div>

            <div class="form-group">
                <label for="status">Status <span class="required">*</span></label>
                <select id="status" name="status" required>
                    <option value="aberta" selected>Aberta</option>
                    <option value="agendada">Agendada</option>
                    <option value="em_andamento">Em andamento</option>
                </select>
            </div>
        </div>

        <!-- Linha 2: Tipo de Serviço e Usuário de Abertura -->
        <div class="form-row">
            <div class="form-group">
                <label for="tipo_servico_id">Tipo de Serviço <span class="required">*</span></label>
                <select id="tipo_servico_id" name="tipo_servico_id" required>
                    <option value="" disabled selected>Selecione um tipo de serviço</option>
                    <?php if (!empty($tiposServico)): ?>
                        <?php foreach ($tiposServico as $tipo): ?>
                            <option value="<?= htmlspecialchars($tipo['id']) ?>">
                                <?= htmlspecialchars($tipo['descricao']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
             <!-- Linha 2: Tipo de Serviço e Usuário de Abertura -->

            <div class="form-group">
                <label for="usuario_abertura_nome">Usuário de Abertura <span class="required">*</span></label>
                <!-- Envia o ID do usuário logado de forma oculta -->
                <input
                    type="hidden"
                    id="usuario_abertura_id"
                    name="usuario_abertura_id"
                    value="<?= htmlspecialchars($idUsuario ?? '') ?>"
                    required
                >
                <input
                    type="text"
                    id="usuario_abertura_nome"
                    value="<?= htmlspecialchars($nomeUsuario ?? $_SESSION['usuario_nome'] ?? 'Utilizador') ?>"
                    readonly
                >
            </div>
        </div>

        <div class="form-row form-row-3">
                <div class="form-group">
                    <label for="tecnico_id">Técnico</label>
                    <select id="tecnico_id" name="tecnico_id">
                        <option value="" selected>Selecione um técnico</option>
                        <?php if (!empty($tecnicos)): ?>
                            <?php foreach ($tecnicos as $tecnico): ?>
                                <option value="<?= htmlspecialchars($tecnico['id']) ?>">
                                    <?= htmlspecialchars($tecnico['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="cidade_id">Cidade <span class="required">*</span></label>
                    <select id="cidade_id" name="cidade_id" required>
                        <option value="" disabled selected>Selecione uma cidade</option>
                        <?php if (!empty($cidades)): ?>
                            <?php foreach ($cidades as $cidade): ?>
                                <option value="<?= htmlspecialchars($cidade['id']) ?>">
                                    <?= htmlspecialchars($cidade['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="bairro_id">Bairro <span class="required">*</span></label>
                    <select id="bairro_id" name="bairro_id" required>
                        <option value="" disabled selected>Selecione um bairro</option>
                        <?php if (!empty($bairros)): ?>
                            <?php foreach ($bairros as $bairro): ?>
                                <option
                                    value="<?= htmlspecialchars($bairro['id']) ?>"
                                    data-cidade-id="<?= htmlspecialchars($bairro['cidade_id'] ?? '') ?>"
                                >
                                    <?= htmlspecialchars($bairro['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

        <!-- Linha 3: Datas -->
        <div class="form-row form-row-3">
            <div class="form-group">
                <label for="data_abertura">Data de Abertura <span class="required">*</span></label>
                <input
                    type="datetime-local"
                    id="data_abertura"
                    name="data_abertura"
                    value="<?= date('Y-m-d\TH:i') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="data_agendamento">Data de Agendamento</label>
                <input
                    type="datetime-local"
                    id="data_agendamento"
                    name="data_agendamento"
                >
            </div>
        </div>

        <!-- Linha 4: Observações -->
        <div class="form-group">
            <label for="observacoes">Observações</label>
            <textarea
                id="observacoes"
                name="observacoes"
                rows="4"
                placeholder="Descreva detalhes do serviço, equipamentos ou informações adicionais..."
            ></textarea>
        </div>

        <!-- Ações -->
        <div class="form-actions">
            <button type="reset" class="btn btn-secondary">
                <i class="fa-solid fa-eraser"></i> Limpar
            </button>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Cadastrar OS
            </button>
        </div>

    </form>
</section>   
    </main>

    <script src="/os_controller/public/assets/js/inatividade.js"></script>
    <script src="/os_controller/public/assets/js/dropdown.js"></script>
</body>
</html>