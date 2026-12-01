<?php
require "model/Item.php";
$produto = $_POST['produto'];
$valor = $_POST ['valor'];
$imagem = $_POST ['imagem'];
 

if ($produto == "" || $valor == "" || $imagem == "") {
    echo "Preencha todos os campos. <a href='gerenciar_cardapio.php'>Voltar</a>";
    exit;
}

SalvarItem($produto, $valor, $imagem);
header("Location: gerenciar_cardapio.php");
exit;
?>
