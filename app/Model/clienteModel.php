<?php

// Entidade CLIENTE (tabela "clientes")
class clienteModel {
    public int    $id       = 0;
    public string $nome     = '';
    public string $contrato = '';
    public int    $bairroId = 0;
    public string $endereco = '';

    public function __construct(array $linha = []) {
        if ($linha) {
            $this->id       = (int) $linha['id'];
            $this->nome     = $linha['nome'];
            $this->contrato = $linha['contrato'];
            $this->bairroId = (int) $linha['bairro_id'];
            $this->endereco = $linha['endereco'];
        }
    }
}
