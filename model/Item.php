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
    
    if ($extensao != "jpg" && $extensao != "jpeg" && $extensao != "png" && $extensao != "webp") {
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


// Reescreve o arquivo inteiro com a lista recebida (sem FILE_APPEND).
function gravarItens($Itens) {
    $texto = "";
    foreach ($Itens as $Item) {
        $texto = $texto . $Item["produto"] . "|" . $Item["valor"] . "|" . $Item["imagem"] . "|" . "\n";
    }
    file_put_contents(__DIR__ . "/../itens.txt", $texto);
}

// Apaga o arquivo de imagem, desde que nenhum outro item use o mesmo arquivo.
function apagarImagemProduto($imagem, $Itens) {
    foreach ($Itens as $Item) {
        if ($Item["imagem"] === $imagem) {
            return;
        }
    }
    $caminho = PASTA_PRODUTOS . basename($imagem);
    if ($imagem !== "" && is_file($caminho)) {
        unlink($caminho);
    }
}

// Devolve um item só (pela posição na lista) ou null se a posição não existir. usado pelo editar/atualizar. nn é o msm de procurar no cardapio normal
function buscarItem($indice) {
    $Itens = listarItem();
    if (!isset($Itens[$indice])) {
        return null;
    }
    return $Itens[$indice];
}

// Lê tudo, tira o item com unset e grava tudo de novo.
function excluirItem($indice) {
    $Itens = listarItem();
    if (isset($Itens[$indice])) {
        $imagem = $Itens[$indice]["imagem"];
        unset($Itens[$indice]);
        gravarItens($Itens);
        apagarImagemProduto($imagem, $Itens);
    }
}

// Troca o item daquela posição por um novo e grava tudo de volta.
function atualizarItem($indice, $produto, $valor, $imagem) {
    $Itens = listarItem();
    if (isset($Itens[$indice])) {
        $imagemAntiga = $Itens[$indice]["imagem"];
        $Itens[$indice] = [
            "produto" => $produto,
            "valor"   => $valor,
            "imagem"  => $imagem
        ];
        gravarItens($Itens);
        if ($imagemAntiga !== $imagem) {
            apagarImagemProduto($imagemAntiga, $Itens);
        }
    }
}

function validarItem($produto, $valor) {
    if ($produto == "" || $valor == "") {
        return "Preencha todos os campos.";
    }
    if (strpos($produto, "|") !== false) {
        return "Não use o caractere | no nome do produto.";
    }
    if (!is_numeric($valor)) {
        return "O valor precisa ser um número.";
    }
    if ($valor < 0) {
        return "O valor não pode ser negativo.";
    }
    return "";}

    // Devolve só os itens cujo nome contém o texto buscado (sem diferenciar maiúsculas).
function buscarItens($termo) {
    //barra de pequisa do cardapio view
    $Itens = listarItem();
    if ($termo == "") {
        return $Itens;
    }
    $encontrados = [];
    foreach ($Itens as $Item) {
        if (stripos($Item["produto"], $termo) !== false) {
            $encontrados[] = $Item;
        }
    }
    return $encontrados;
}