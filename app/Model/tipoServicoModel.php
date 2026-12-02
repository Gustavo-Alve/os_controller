<?php

// Entidade TIPO_SERVICO (tabela "tipos_servico")
class tipoServicoModel {
    public int    $id        = 0;
    public string $descricao = '';
    public bool   $ativo     = true;

    public function __construct(array $linha = []) {
        if ($linha) {
            $this->id        = (int) $linha['id'];
            $this->descricao = $linha['descricao'];
            $this->ativo     = (bool) $linha['ativo'];
        }
    }
}
