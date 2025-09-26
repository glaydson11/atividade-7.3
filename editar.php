<?php
require "db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Validação do ID
if (!$id) {
    echo "<h1>❌ Erro: ID inválido ou não fornecido.</h1>";
    echo '<p><a href="index.php">⬅️ Voltar à Listagem</a></p>';
    mysqli_close($conn);
    exit;
}

// SQL com Prepared Statement para buscar o registro
$sql = "SELECT id, nome, telefone, email, cargo, turno FROM funcionarios WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("❌ Erro ao preparar a instrução SQL: " . mysqli_error($conn));
}

// Binda o parâmetro: i (integer)
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$funcionario = mysqli_fetch_assoc($result);

// Validação: Funcionário não encontrado
if (!$funcionario) {
    echo "<h1>❌ Funcionário não encontrado.</h1>";
    echo '<p>O registro com ID ' . htmlspecialchars($id) . ' não existe mais.</p>';
    echo '<p><a href="index.php">⬅️ Voltar à Listagem</a></p>';
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}

mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Funcionário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editar Funcionário: <?= htmlspecialchars($funcionario['nome']) ?></h1>

    <form action="atualizar.php" method="post">
        
        <input type="hidden" name="id" value="<?= $funcionario['id'] ?>">

        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required value="<?= htmlspecialchars($funcionario['nome']) ?>">

        <label for="telefone">Telefone:</label>
        <input type="tel" id="telefone" name="telefone" required value="<?= htmlspecialchars($funcionario['telefone']) ?>">

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($funcionario['email']) ?>">

        <label for="cargo">Cargo:</label>
        <input type="text" id="cargo" name="cargo" required value="<?= htmlspecialchars($funcionario['cargo']) ?>">

        <label for="turno">Turno:</label>
        <select id="turno" name="turno" required>
            <option value="">Selecione</option>
            <option value="Manhã" <?= $funcionario['turno'] == 'Manhã' ? 'selected' : '' ?>>Manhã</option>
            <option value="Tarde" <?= $funcionario['turno'] == 'Tarde' ? 'selected' : '' ?>>Tarde</option>
            <option value="Noite" <?= $funcionario['turno'] == 'Noite' ? 'selected' : '' ?>>Noite</option>
        </select>
        
        <button type="submit">🔄 Atualizar</button>
        <p><a href="index.php">⬅️ Voltar para Listagem</a></p>
    </form>

    <?php mysqli_close($conn); ?>
</body>
</html>