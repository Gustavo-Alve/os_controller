<?php

// Entidade CIDADE (tabela "cidades")
class cidadeModel {
    public int    $id   = 0;
    public string $nome = '';
    public string $uf   = '';

    public function __construct(array $linha = []) {
        if ($linha) {
            $this->id   = (int) $linha['id'];
            $this->nome = $linha['nome'];
            $this->uf   = $linha['uf'];
        }
    }
}
