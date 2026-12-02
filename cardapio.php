<?php 
require 'model/Item.php';

$Itens = listarItem();
require 'view/cardapio_view.php';