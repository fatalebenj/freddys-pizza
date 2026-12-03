<?php
require "protegido.php";
require "model/Mensagem.php";
$Mensagens = FormularioDeMensagens();
require "view/mensagens_view.php";
?>