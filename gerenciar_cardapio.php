<?php
require 'protegido.php';
require 'model/Item.php';

$Itens = listarItem();
require "view/gerenciar_cardapio_view.php";
