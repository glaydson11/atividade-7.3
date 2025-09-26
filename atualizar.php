<?php
require "db.php";

// Recebe os dados via POST, incluindo o ID (oculto)
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email = trim($_POST['email'] ?? '');
$cargo = trim($_POST['cargo'] ?? '');
$turno = trim($_POST['turno'] ?? '');

$erros = [];

// Validações (Repetidas do salvar.php)
if (!$id) {
    $erros[] = "ID de funcionário inválido para atualização.";
}
if (empty($nome) || empty($telefone) || empty($email) || empty($cargo) || empty($turno)) {
    $erros[] = "Todos os campos são obrigatórios.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = "E-mail inválido. Verifique o formato.";
}
if (!in_array($turno, ['Manhã', 'Tarde', 'Noite'])) {
    $erros[] = "Turno inválido.";
}
if (!preg_match('/^[0-9\s()+-]{8,20}$/', $telefone)) {
    $erros[] = "Telefone inválido.";
}

// Se houver erros, exibe e encerra
if (!empty($erros)) {
    echo "<h1>❌ Erro de Atualização</h1>";
    echo "<ul><li>" . implode("</li><li>", $erros) . "</li></ul>";
    // Link para voltar ao formulário de edição (usa o ID para voltar à página correta)
    echo '<p><a href="editar.php?id=' . htmlspecialchars($id) . '">⬅️ Voltar ao Formulário de Edição</a></p>';
    mysqli_close($conn);
    exit;
}

// SQL com Prepared Statement para UPDATE
$sql = "UPDATE funcionarios SET nome = ?, telefone = ?, email = ?, cargo = ?, turno = ? WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("❌ Erro ao preparar a instrução SQL: " . mysqli_error($conn));
}

// Binda os parâmetros: sssssi (5 strings + 1 integer)
mysqli_stmt_bind_param($stmt, "sssssi", $nome, $telefone, $email, $cargo, $turno, $id);

// Executa a instrução
if (mysqli_stmt_execute($stmt)) {
    // Sucesso: redireciona para a listagem
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header("Location: index.php?msg=updated");
    exit;
} else {
    // Erro de banco
    echo "<h1>❌ Erro ao Atualizar Registro</h1>";
    // Verifica erro de E-mail duplicado
    if (mysqli_errno($conn) == 1062) {
        echo "<p>O e-mail **" . htmlspecialchars($email) . "** já está cadastrado para outro funcionário.</p>";
    } else {
        echo "<p>Falha no banco de dados: " . mysqli_stmt_error($stmt) . "</p>";
    }
    // Link para voltar ao formulário de edição
    echo '<p><a href="editar.php?id=' . htmlspecialchars($id) . '">⬅️ Voltar ao Formulário de Edição</a></p>';
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>