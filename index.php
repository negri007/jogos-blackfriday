<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Jogos</title>
</head>
<body>

    <h2>Cadastro de Jogos - Black Friday</h2>

    <form action="processamento.php" method="POST">
        <label>Nome do Jogo:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Preço Original:</label><br>
        <input type="number" step="0.01" name="preco_original" required><br><br>

        <label>Preço Promocional:</label><br>
        <input type="number" step="0.01" name="preco_promocional" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>

    <hr>

    <h3>Jogos cadastrados:</h3>

    <?php include 'listar.php'; ?>

</body>
</html>