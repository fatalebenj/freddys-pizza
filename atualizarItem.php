<?php

require "model/Item.php";
$indice = $_POST['indice'];
$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$motivo = $_POST['motivo'];

if ($titulo == "" || $autor == "" || $motivo == "") {
echo "Preencha todos os campos. <a href='livro_editar.php?i=" . $indice .
"'>Voltar</a>";
exit;
}

atualizarItem($indice, $titulo, $autor, $motivo);
header("Location: gerenciar.php");
exit;