<?php
require "db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Validação do ID
if (!$id) {
    echo "<h1>❌ Erro de Exclusão: ID inválido.</h1>";
    echo '<p><a href="index.php">⬅️ Voltar à Listagem</a></p>';
    mysqli_close($conn);
    exit;
}

// SQL com Prepared Statement para DELETE
$sql = "DELETE FROM funcionarios WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("❌ Erro ao preparar a instrução SQL: " . mysqli_error($conn));
}

// Binda o parâmetro: i (integer)
mysqli_stmt_bind_param($stmt, "i", $id);

// Executa a instrução
if (mysqli_stmt_execute($stmt)) {
    // Sucesso: redireciona para a listagem
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header("Location: index.php?msg=deleted");
    exit;
} else {
    // Erro de banco
    echo "<h1>❌ Erro ao Excluir Registro</h1>";
    echo "<p>Falha no banco de dados: " . mysqli_stmt_error($stmt) . "</p>";
    echo '<p><a href="index.php">⬅️ Voltar à Listagem</a></p>';
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>