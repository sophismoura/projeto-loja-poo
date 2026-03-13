<?php

class Cliente {

    // Definir atributos
    public $cpf, $nome, $email;

    // Definir os métodos
    public function exibirDados()
    {
        return 
        '
        <h4>DADOS DO CLIENTE</h4><hr>
        <h5>Nome: </h5>' . $this->nome . '
        <h5>CPF: </h5>' . $this->cpf . '
        ';
    }

}