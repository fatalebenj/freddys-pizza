<?php
// CONTROLLER que cadastra um item pela página do organizador.
require "protegido.php";
require "model/Item.php";

$produto = $_POST["produto"] ?? "";
$valor   = $_POST["valor"] ?? "";

$erro = validarItem($produto, $valor);
if ($erro != "") {
    echo $erro . " <a href='gerenciar_cardapio.php'>Voltar</a>";
    exit;
}

if (!isset($_FILES["imagem"])) {
    echo "Envie uma imagem. <a href='gerenciar_cardapio.php'>Voltar</a>";
    exit;
}

$nomeImagem = SalvarImagemProduto($_FILES["imagem"]);
if ($nomeImagem === false) {
    echo "Não foi possível enviar a imagem. Use JPG, PNG ou WEBP. <a href='gerenciar_cardapio.php'>Voltar</a>";
    exit;
}

SalvarItem($produto, $valor, $nomeImagem);
header("Location: gerenciar_cardapio.php");
exit;