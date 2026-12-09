<?php
// Dados para conectar ao MySQL local.
$servidor = "localhost";
$banco = "dbescola";
$usuario = "root";
$senha = "123456";

//abre a concexão com o banco.
$conexao = mysqli_connect(
    $servidor,
    $usuario,
    $senha,
    $banco
);

//Verifica se a conexão foi realizada.
if(!$conexao) {
    die("Erro na conexão:". mysqli_connect_errno());
}

//Define o padrao de caracteres para aceitar acentos.
mysqli_set_charset($conexao, "utf8mb4");
?>