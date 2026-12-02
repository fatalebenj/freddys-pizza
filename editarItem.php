<?php
// CONTROLLER que mostra o formulário de edição já preenchido.
require 'protegido.php';
require 'model/Item.php';

$indice = $_GET['i'] ?? "";
$Item = buscarItem($indice);

if ($Item == null) {
    header("Location: gerenciar_cardapio.php");
    exit;
}

require 'view/editar_item_view.php';
