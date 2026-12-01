<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar livros</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require 'view/header.php'; ?>
    <main>>
        <p><a href="cardapio.php">Ver como visitante</a></p>
        <form action="salvarItem.php" method="post">
            <label>Produto:</label><br>
            <input type="text" name="produto" size="30" maxlength="80"><br>
            <label>Valor:</label><br>
            <input type="number" name="valor" size="30" maxlength="60"><br>
            <label>imagem:</label><br>
            <input type="file" name="imagem" size="30" maxlength="200"><br>
            <button type="submit">Cadastrar item</button>
        </form>
        <?php if (count($Itens) === 0): ?>
            <p>Nenhum item cadastrado ainda.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Valor</th>
                        <th>imagem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($Itens as $Item): ?>
                        <tr>
                            <td><?php echo $Item["produto"]; ?></td>
                            <td><?php echo $Item["valor"]; ?></td>
                            <td><img src="<?php echo $Item["motivo"]; ?>"></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
    <?php require 'view/footer.php'; ?>
</body>

</html>