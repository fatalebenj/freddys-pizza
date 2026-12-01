<?php

const PASTA_PRODUTOS = __DIR__ . "/../assets/produtos/";

function SalvarItem($produto, $valor, $imagem) {
    $linha = $produto . "|" . $valor . "|" . $imagem . "|" . "\n";
    file_put_contents(__DIR__ . "/../itens.txt", $linha, FILE_APPEND);
}

// Recebe o $_FILES['imagem'], valida e move para assets/produtos/.
// Retorna o nome do arquivo salvo ou false se der erro.
function SalvarImagemProduto($arquivo) {
    if ($arquivo["error"] !== UPLOAD_ERR_OK) {
        return false;
    }

    $nomeimg = pathinfo($arquivo["name"], PATHINFO_FILENAME);
    $extensao = strtolower(pathinfo($arquivo["name"], PATHINFO_EXTENSION));
    
    if ($extensao != "jpg" || $extensao != "jpeg" || $extensao != "png" || $extensao != "webp") {
        return false;
    }

    $nome =  $nomeimg . uniqid() . "." . $extensao;
    move_uploaded_file($arquivo["tmp_name"], PASTA_PRODUTOS . $nome);
    return $nome;
}

function listarItem() {
    $arquivo = __DIR__ . "/../itens.txt";
    $Itens = [];
    if (!file_exists($arquivo)) {
        return $Itens;
    }
    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($linhas as $linha) {
        $partes = explode("|", $linha, 4);
        if (count($partes) < 3) {
            continue;
        }
        $Itens[] = [
            "produto" => $partes[0],
            "valor"   => $partes[1],
            "imagem"  => $partes[2],
        ];
    }
    return $Itens;
}
