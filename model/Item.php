<?php

function SalvarItem ($produto, $valor, $imagem) {
    $linha = $produto . "|" . $valor . "|" . $imagem . "|" ."\n";
    file_put_contents("itens.txt", $linha, FILE_APPEND);

}

function listarItem(){
#Função de adicionar item
$arquivo =__DIR__."/../itens.txt";
if (file_exists($arquivo)) {
 $linhas = file($arquivo, FILE_IGNORE_NEW_LINES);
 $Itens = [];
 foreach ($linhas as $linha){
    $partes = explode("|", $linha,4);
    $Itens[]= [
        "produto"=> $partes[0],
        "valor"=> $partes[1],
        "imagem"=> $partes[2],
    ];
 }
 return $Itens;
}
return[];
}
return[];
?>