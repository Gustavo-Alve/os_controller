<?php

// Entidade HISTORICO_OS (tabela "historico_os")
class historicoOsModel {
    // Tipos de ação registrados no histórico
    const ACAO_ABERTURA     = 'abertura';
    const ACAO_EDICAO       = 'edicao';
    const ACAO_STATUS       = 'status';
    const ACAO_TEC_ATRIBUIDO = 'tecnico_atribuido';
    const ACAO_TEC_REMOVIDO  = 'tecnico_removido';
    const ACAO_TEC_ALTERADO  = 'responsavel_alterado';

    // Texto exibido na tela para cada ação
    const ROTULOS = [
        self::ACAO_ABERTURA      => 'Abertura',
        self::ACAO_EDICAO        => 'Edição',
        self::ACAO_STATUS        => 'Mudança de status',
        self::ACAO_TEC_ATRIBUIDO => 'Técnico vinculado',
        self::ACAO_TEC_REMOVIDO  => 'Técnico removido',
        self::ACAO_TEC_ALTERADO  => 'Responsável alterado',
    ];

    public int     $id        = 0;
    public string  $osId      = '';
    public int     $usuarioId = 0;
    public string  $dataHora  = '';
    public string  $acao      = '';
    public ?string $descricao = null;

    public function __construct(array $linha = []) {
        if ($linha) {
            $this->id        = (int) $linha['id'];
            $this->osId      = $linha['os_id'];
            $this->usuarioId = (int) $linha['usuario_id'];
            $this->dataHora  = $linha['data_hora'];
            $this->acao      = $linha['acao'];
            $this->descricao = $linha['descricao'];
        }
    }
}
