<?php
require "protegido.php";
require "model/Item.php";

$produto = trim($_POST["produto"] ?? "");
$valor   = trim($_POST["valor"] ?? "");

if ($produto === "" || $valor === "" || !isset($_FILES["imagem"])) {
    echo "Preencha todos os campos. <a href='gerenciar_cardapio.php'>Voltar</a>";
    exit;
}

$nomeImagem = SalvarImagemProduto($_FILES["imagem"]);
if ($nomeImagem === false) {
    echo "Não foi possível enviar a imagem. Use JPG, PNG, WEBP ou GIF de até 5 MB. <a href='gerenciar_cardapio.php'>Voltar</a>";
    exit;
}

SalvarItem($produto, $valor, $nomeImagem);
header("Location: gerenciar_cardapio.php");
exit;
