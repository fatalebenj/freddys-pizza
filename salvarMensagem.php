<?php
require "model/Mensagem.php";
$nome = $_POST['nome'];
$telefone = $_POST ['fone'];
$email = $_POST ['email'];
$mensagem = $_POST['mensagem'];
 

$erro = validarMensagem($nome, $email, $telefone, $mensagem);
if ($erro != "") {
echo $erro . " <a href='index.html'>Voltar</a>";
exit;
}

SalvarMensagem($nome, $telefone, $email, $mensagem);
header("Location: index.html");
exit;
?>
