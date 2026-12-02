<?php

// Controle de permissões do sistema.
class Permissao {
    const LEITURA = 'reader';
    const EDICAO  = 'editor';

    // TODO: mapa CARGO => NÍVEL. Ainda não definido
    // Exemplo futuro: 'reader' => self::LEITURA, 'admin' => self::EDICAO
    private const MAPA_CARGOS = [];

    // TODO: nível usado enquanto o mapa acima estiver vazio.
    private const NIVEL_PADRAO = self::EDICAO;

    // Retorna o nível de permissão do usuário logado (a partir do cargo salvo na sessão)
    public static function nivel(): string {
        if (!isset($_SESSION['usuario_id'])) {
            return self::LEITURA;
        }

        $cargo = $_SESSION['tipo_usuario'] ?? '';
        return self::MAPA_CARGOS[$cargo] ?? self::NIVEL_PADRAO;
    }

    // Todo usuário logado pode consultar
    public static function podeLer(): bool {
        return isset($_SESSION['usuario_id']);
    }

    // Criar, editar, mudar status e atribuir/remover técnicos
    public static function podeEscrever(): bool {
        return self::podeLer() && self::nivel() === self::EDICAO;
    }
}
