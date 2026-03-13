<?php

include '../classes/Cliente.php';

if ($_POST) {
    
    $cliente = new Cliente; // objeto (instância)

    // Definir os atributos
    $cliente->nome  = $_POST['nome'];
    $cliente->cpf   = $_POST['cpf'];
    $cliente->email = $_POST['email'];
    $cliente->idade = $_POST['idade'];
    $cliente->nascimento = $_POST['nascimento'];
    $cliente->telefone = $_POST['telefone'];

    // Exibir os dados 
    echo $cliente->exibirDados();

    //var_dump($cliente); // "raio-x"

} else {
    echo 'Acesso indevido! Preencha os dados do formulário.';
}