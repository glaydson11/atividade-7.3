<?php
require "db.php";

// Recebe os dados via POST
$nome = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email = trim($_POST['email'] ?? '');
$cargo = trim($_POST['cargo'] ?? '');
$turno = trim($_POST['turno'] ?? '');

$erros = [];

// Validações do lado do servidor
if (empty($nome) || empty($telefone) || empty($email) || empty($cargo) || empty($turno)) {
    $erros[] = "Todos os campos são obrigatórios.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = "E-mail inválido. Verifique o formato.";
}

if (!in_array($turno, ['Manhã', 'Tarde', 'Noite'])) {
    $erros[] = "Turno inválido. Escolha entre Manhã, Tarde ou Noite.";
}

// Telefone: Apenas dígitos e sinais básicos (simplificação)
if (!preg_match('/^[0-9\s()+-]{8,20}$/', $telefone)) {
    $erros[] = "Telefone inválido. Use apenas dígitos e sinais básicos ((), -, +).";
}


// Se houver erros, exibe e encerra
if (!empty($erros)) {
    echo "<h1>❌ Erro de Cadastro</h1>";
    echo "<ul><li>" . implode("</li><li>", $erros) . "</li></ul>";
    echo '<p><a href="criar.php">⬅️ Voltar ao Formulário</a></p>';
    mysqli_close($conn);
    exit;
}

// SQL com Prepared Statement
$sql = "INSERT INTO funcionarios (nome, telefone, email, cargo, turno) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("❌ Erro ao preparar a instrução SQL: " . mysqli_error($conn));
}

// Binda os parâmetros: sssss (5 strings)
mysqli_stmt_bind_param($stmt, "sssss", $nome, $telefone, $email, $cargo, $turno);

// Executa a instrução
if (mysqli_stmt_execute($stmt)) {
    // Sucesso: redireciona para a listagem
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header("Location: index.php?msg=success");
    exit;
} else {
    // Erro (ex: e-mail duplicado ou falha de banco)
    echo "<h1>❌ Erro ao Inserir Registro</h1>";
    
    // Verifica erro de E-mail duplicado (código 1062 para chaves duplicadas no MySQL)
    if (mysqli_errno($conn) == 1062) {
        echo "<p>O e-mail **" . htmlspecialchars($email) . "** já está cadastrado. Por favor, use outro.</p>";
    } else {
        echo "<p>Falha no banco de dados: " . mysqli_stmt_error($stmt) . "</p>";
    }
    
    echo '<p><a href="criar.php">⬅️ Voltar ao Formulário</a></p>';
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>