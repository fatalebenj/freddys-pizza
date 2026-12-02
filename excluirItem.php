<?php
// CONTROLLER que exclui o item cujo número chegou na URL (excluirItem.php?i=2).
require 'protegido.php';
require 'model/Item.php';

$indice = $_GET['i'] ?? "";
excluirItem($indice);

header("Location: gerenciar_cardapio.php");
exit;
