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
        <strong>Nome: </strong>' . $this->nome . '<br>
        <strong>CPF: </strong>' . $this->cpf . '<br>
        ';
    }

}