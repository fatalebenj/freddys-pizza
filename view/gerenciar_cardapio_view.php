<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar cardápio - Freddy Fazbear's Pizza</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="assets/favicon.ico" type="image/x-icon">
</head>

<body>
    <?php require 'view/header.php'; ?>
    <main class="area-gerenciar">
        <h1>Gerenciar cardápio</h1>
        <p class="link-visitante"><a href="cardapio.php">Ver como visitante</a></p>

        <details>
            <summary class="adicionar-label">Adicionar item</summary>
            <form class="form-item" action="salvarItem.php" method="post" enctype="multipart/form-data">
                <div class="campo">
                    <label for="produto">Produto:</label>
                    <input type="text" id="produto" name="produto" maxlength="80" required>
                </div>
                <div class="campo">
                    <label for="valor">Valor (R$):</label>
                    <input type="number" id="valor" name="valor" min="0" step="0.01" required>
                </div>
                <div class="campo">
                    <label for="imagem">Imagem:</label>
                    <input type="file" id="imagem" name="imagem" accept="image/png, image/jpeg, image/webp" required>
                </div>
                <button type="submit">Cadastrar item</button>
            </form>
        </details>
        <?php if (count($Itens) === 0): ?>
            <p>Nenhum item cadastrado ainda.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Imagem</th>
                        <th>Produto</th>
                        <th>Valor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($Itens as $indice => $Item): ?>
                        <tr>
                            <td><img src="assets/produtos/<?php echo rawurlencode($Item["imagem"]); ?>"
                                    alt="<?php echo $Item["produto"]; ?>" height="100" class="img-produto"></td>
                            <td><?php echo $Item["produto"]; ?></td>
                            <td>R$ <?php echo $Item["valor"]; ?></td>
                            <td>
                                <div class="cardapio-actions">
                                    <a href="editarItem.php?i=<?php echo $indice; ?>" class="btn editaritem-btn">
                                        <img src="assets/editar_icon.png" alt="Editar" title="Editar" width="40"></a>
                                    <a href="excluirItem.php?i=<?php echo $indice; ?>"
                                        onclick="return confirm('Excluir este item?')" class="btn excluiritem-btn">
                                        <img src="assets/excluir_icon.png" alt="Excluir" title="Excluir" width="40"></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
    <?php require 'view/footer.php'; ?>
</body>

</html>