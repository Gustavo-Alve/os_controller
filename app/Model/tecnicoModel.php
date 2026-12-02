<?php

// Entidade TÉCNICO (tabela "tecnicos")
class tecnicoModel {
    public int    $id    = 0;
    public string $nome  = '';
    public bool   $ativo = true;

    public function __construct(array $linha = []) {
        if ($linha) {
            $this->id    = (int) $linha['id'];
            $this->nome  = $linha['nome'];
            $this->ativo = (bool) $linha['ativo'];
        }
    }
}
