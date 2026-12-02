<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio - Freddy Fazbear's Pizza</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="assets/favicon.ico" type="image/x-icon">
</head>

<body>
    <header>
        <div id="head1">
            <img src="assets/logo.webp" width="150" height="150">
            <a href="index.html">
                <h1>PIZZARIA DO FREDDY FAZBEAR</h1>
            </a>
            <h3>desde 1987</h3>
        </div>
        <div id="head2">
            <div id="overlay-head2">
                <a href="index.html">
                    <h2>fale com a gente</h2>
                </a>
            </div>
        </div>
    </header>
    <main class="area-cardapio">
        <h1>nosso cardápio</h1>
        <form class="pesquisa" action="cardapio.php" method="get">
            <input type="text" name="busca" placeholder="Pesquise algum item..." value="<?php echo $busca; ?>">
            <button type="submit"> <img src="assets/procurar_icon.png" width="80"> </button>
        </form>

        <?php if (count($Itens) === 0): ?>
            <?php if ($busca != ""): ?>
                <p>Nenhum item encontrado.</p>
            <?php else: ?>
                <p>Nenhum item no cardápio ainda.</p>
            <?php endif; ?>
        <?php else: ?>
            <div class="cards">
                <?php foreach ($Itens as $Item): ?>
                    <div class="card-item">
                        <img src="assets/produtos/<?php echo rawurlencode($Item["imagem"]); ?>"
                            alt="<?php echo $Item["produto"]; ?>">
                        <div class="card-info">
                            <h3><?php echo $Item["produto"]; ?></h3>
                            <p>R$ <?php echo number_format($Item["valor"], 2, ",", "."); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
    <footer>
        <div class="footer-info">
            <div class="footer-linha">
                <img src="assets/logo.webp" width="40" alt="">
                <h4>TI422 2026 <span class="footer-sep">\</span> por Benjamin Constant Silva, Emilly Ferreira, João Pedro
                    Silva, Nicoly de Jesus e Thácila Vitorino</h4>
            </div>
            <h4>Ícones (Procurar, Editar, Excluir, Cardápio e Mensagens) por <a href="https://www.flaticon.com/br/autores/wahyu-adam">Wehyu Adam - Flaticon</a></h4>
            <h4>Fotos das Pizzas por Domino's Pizza Brasil. Freddy Fazbear, FNaF e outros símbolos são de autoria de Scott Cawthon.</h4>
        </div>
        <a href="login.php" class="footer-admin">
            <h4>página do administrador</h4>
        </a>
    </footer>
</body>

</html>