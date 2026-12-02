<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar item - Freddy Fazbear's Pizza</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="assets/favicon.ico" type="image/x-icon">
</head>
<body>
    <?php require 'view/header.php'; ?>
    <main class="area-gerenciar">
        <h1>Editar item</h1>

        <form class="form-item" action="atualizarItem.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="indice" value="<?php echo htmlspecialchars($indice); ?>">
            <div class="campo">
                <label for="produto">Produto:</label>
                <input type="text" id="produto" name="produto" maxlength="80" required
                       value="<?php echo htmlspecialchars($Item["produto"]); ?>">
            </div>
            <div class="campo">
                <label for="valor">Valor (R$):</label>
                <input type="number" id="valor" name="valor" min="0" step="0.01" required
                       value="<?php echo htmlspecialchars($Item["valor"]); ?>">
            </div>
            <div class="campo">
                <label>Imagem atual:</label>
                <img src="assets/produtos/<?php echo rawurlencode($Item["imagem"]); ?>" alt="<?php echo htmlspecialchars($Item["produto"]); ?>" height="100">
            </div>
            <div class="campo">
                <label for="imagem">Trocar imagem (opcional):</label>
                <input type="file" id="imagem" name="imagem" accept="image/png, image/jpeg, image/webp">
            </div>
            <button type="submit">Salvar alterações</button>
        </form>

        <p class="link-visitante"><a href="gerenciar_cardapio.php">Cancelar</a></p>
    </main>
    <?php require 'view/footer.php'; ?>
</body>

</html>
