<?php

class osModel {
    const STATUS_ABERTA       = 'aberta';
    const STATUS_AGENDADA     = 'agendada';
    const STATUS_EM_ANDAMENTO = 'em_andamento';
    const STATUS_CONCLUIDA    = 'concluida';
    const STATUS_CANCELADA    = 'cancelada';

    // Status válidos e o texto exibido na tela
    const STATUS = [
        self::STATUS_ABERTA       => 'Aberta',
        self::STATUS_AGENDADA     => 'Agendada',
        self::STATUS_EM_ANDAMENTO => 'Em andamento',
        self::STATUS_CONCLUIDA    => 'Concluída',
        self::STATUS_CANCELADA    => 'Cancelada',
    ];

    // Para quais status cada status pode ir. Concluída e cancelada são finais.
    const TRANSICOES = [
        self::STATUS_ABERTA       => [self::STATUS_AGENDADA, self::STATUS_EM_ANDAMENTO, self::STATUS_CANCELADA],
        self::STATUS_AGENDADA     => [self::STATUS_ABERTA, self::STATUS_EM_ANDAMENTO, self::STATUS_CANCELADA],
        self::STATUS_EM_ANDAMENTO => [self::STATUS_AGENDADA, self::STATUS_CONCLUIDA, self::STATUS_CANCELADA],
        self::STATUS_CONCLUIDA    => [],
        self::STATUS_CANCELADA    => [],
    ];

    public ?string $numeroOs         = null;
    public ?string $dataAbertura     = null;
    public ?string $dataAgendamento  = null;
    public ?string $dataConclusao    = null;
    public string  $status           = self::STATUS_ABERTA;
    public ?string $observacoes      = null;
    public ?string $solucao          = null;
    public int     $clienteId        = 0;
    public int     $tipoServicoId    = 0;
    public int     $usuarioAberturaId = 0;

    // Erros de conversão encontrados ao ler o formulário
    private array $erros = [];

    // Monta o objeto a partir de uma linha do banco
    public function __construct(array $linha = []) {
        if ($linha) {
            $this->numeroOs          = $linha['numero_os'] ?? null;
            $this->dataAbertura      = $linha['data_abertura'] ?? null;
            $this->dataAgendamento   = $linha['data_agendamento'] ?? null;
            $this->dataConclusao     = $linha['data_conclusao'] ?? null;
            $this->status            = $linha['status'] ?? self::STATUS_ABERTA;
            $this->observacoes       = $linha['observacoes'] ?? null;
            $this->solucao           = $linha['solucao'] ?? null;
            $this->clienteId         = (int) ($linha['cliente_id'] ?? 0);
            $this->tipoServicoId     = (int) ($linha['tipo_servico_id'] ?? 0);
            $this->usuarioAberturaId = (int) ($linha['usuario_abertura_id'] ?? 0);
        }
    }

    // Preenche os campos editáveis a partir do $_POST do formulário
    public function preencherDoFormulario(array $post): void {
        $this->erros = [];

        $this->clienteId      = (int) ($post['cliente_id'] ?? 0);
        $this->tipoServicoId  = (int) ($post['tipo_servico_id'] ?? 0);
        $this->observacoes    = self::textoOuNull($post['observacoes'] ?? '');

        // A solução só vem no formulário de edição
        if (array_key_exists('solucao', $post)) {
            $this->solucao = self::textoOuNull($post['solucao']);
        }

        $bruto = trim((string) ($post['data_agendamento'] ?? ''));
        $this->dataAgendamento = self::normalizarDataHora($bruto);
        if ($bruto !== '' && $this->dataAgendamento === null) {
            $this->erros[] = 'Data de agendamento inválida.';
        }
    }

    // Retorna a lista de mensagens de erro (vazia = tudo certo)
    public function validar(): array {
        $erros = $this->erros;

        if ($this->clienteId <= 0) {
            $erros[] = 'Selecione o cliente.';
        }
        if ($this->tipoServicoId <= 0) {
            $erros[] = 'Selecione o tipo de serviço.';
        }

        return $erros;
    }

    public function statusAtualPodeIrPara(string $novoStatus): bool {
        return in_array($novoStatus, self::TRANSICOES[$this->status] ?? [], true);
    }

    public static function statusValido(string $status): bool {
        return isset(self::STATUS[$status]);
    }

    public static function statusFinal(string $status): bool {
        return empty(self::TRANSICOES[$status] ?? []);
    }

    // Converte "2026-11-27T14:30" (campo datetime-local) ou "2026-11-27 14:30:00" para
    // o formato do banco. Retorna null se vazio ou inválido.
    public static function normalizarDataHora(?string $valor): ?string {
        $valor = trim((string) $valor);
        if ($valor === '') {
            return null;
        }

        foreach (['Y-m-d\TH:i', 'Y-m-d\TH:i:s', 'Y-m-d H:i:s', 'Y-m-d H:i'] as $formato) {
            $data = DateTime::createFromFormat($formato, $valor);
            if ($data !== false && $data->format($formato) === $valor) {
                return $data->format('Y-m-d H:i:s');
            }
        }

        return null;
    }

    private static function textoOuNull($valor): ?string {
        $valor = trim((string) $valor);
        return $valor === '' ? null : $valor;
    }
}
