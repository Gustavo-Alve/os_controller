<?php

// Entidade BAIRRO (tabela "bairros")
class bairroModel {
    public int    $id       = 0;
    public string $nome     = '';
    public int    $cidadeId = 0;

    public function __construct(array $linha = []) {
        if ($linha) {
            $this->id       = (int) $linha['id'];
            $this->nome     = $linha['nome'];
            $this->cidadeId = (int) $linha['cidade_id'];
        }
    }
}
