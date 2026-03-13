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
        <strong>Email: </strong>' . $this->email . '<br>
        <strong>Idade: </strong>' . $this->idade . '<br>
        <strong>Data de Nascimento: </strong>' . $this->nascimento . '<br>
        <strong>Telefone: </strong>' . $this->telefone . '<br>
        ';
    }

}