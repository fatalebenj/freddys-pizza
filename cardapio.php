<?php
// CONTROLLER do cardápio público: pede os itens ao Model (todos, ou só os da busca).
require 'model/Item.php';

if (isset($_GET['busca'])) {
    $busca = $_GET['busca'];
} else {
    $busca = "";
}

$Itens = buscarItens($busca);
require 'view/cardapio_view.php';