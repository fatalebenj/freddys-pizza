<?php
// CONTROLLER que grava a edição de um item.
require 'protegido.php';
require 'model/Item.php';

$indice  = $_POST['indice'] ?? "";
$produto = $_POST['produto'] ?? "";
$valor   = $_POST['valor'] ?? "";

$itemAtual = buscarItem($indice);
if ($itemAtual == null) {
    header("Location: gerenciar_cardapio.php");
    exit;
}

$voltar = "<a href='editarItem.php?i=" . urlencode($indice) . "'>Voltar</a>";

$erro = validarItem($produto, $valor);
if ($erro != "") {
    echo $erro . " " . $voltar;
    exit;
}

// A imagem é opcional na edição: se nenhuma nova foi enviada, mantém a atual.
$nomeImagem = $itemAtual["imagem"];
if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] !== UPLOAD_ERR_NO_FILE) {
    $nomeImagem = SalvarImagemProduto($_FILES["imagem"]);
    if ($nomeImagem === false) {
        echo "Não foi possível enviar a imagem. Use JPG, PNG ou WEBP. " . $voltar;
        exit;
    }
}

atualizarItem($indice, $produto, $valor, $nomeImagem);
header("Location: gerenciar_cardapio.php");
exit;