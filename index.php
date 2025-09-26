<?php
require "db.php";

// Título e Consulta
$sql = "SELECT id, nome, telefone, email, cargo, turno FROM funcionarios";
$result = mysqli_query($conn, $sql);

// Validação/Erro: Caso a consulta falhe
if (!$result) {
    die("❌ Erro na consulta de listagem: " . mysqli_error($conn));
}

$num_funcionarios = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Funcionários</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f9;
            color: #333;
        }

        h1 {
            color: #0056b3;
            border-bottom: 2px solid #0056b3;
            padding-bottom: 10px;
        }

        p a {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        p a:hover {
            background-color: #218838;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        thead tr {
            background-color: #007bff;
            color: white;
        }

        th {
            font-weight: bold;
            text-transform: uppercase;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #f1f1f1;
        }

        td a {
            color: #007bff;
            text-decoration: none;
            margin-right: 5px;
        }

        td a:hover {
            text-decoration: underline;
        }

        td a[href*="excluir"] {
            color: #dc3545; /* Vermelho para o link Excluir */
        }
    </style>
    
    <script>
        function confirmarExclusao(nome) {
            return confirm("Tem certeza que deseja excluir o funcionário(a) " + nome + "?");
        }
    </script>
</head>
<body>
    <h1>📋 Gestão de Funcionários</h1>
    <p><a href="criar.php">➕ Cadastrar novo funcionário</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Telefone</th>
                <th>E-mail</th>
                <th>Cargo</th>
                <th>Turno</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($num_funcionarios > 0) : ?>
                <?php while ($funcionario = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $funcionario['id'] ?></td>
                        <td><?= htmlspecialchars($funcionario['nome']) ?></td>
                        <td><?= htmlspecialchars($funcionario['telefone']) ?></td>
                        <td><?= htmlspecialchars($funcionario['email']) ?></td>
                        <td><?= htmlspecialchars($funcionario['cargo']) ?></td>
                        <td><?= $funcionario['turno'] ?></td>
                        <td>
                            <a href="editar.php?id=<?= $funcionario['id'] ?>">Editar</a> |
                            <a href="excluir.php?id=<?= $funcionario['id'] ?>" 
                               onclick="return confirmarExclusao('<?= htmlspecialchars($funcionario['nome']) ?>');">Excluir</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Nenhum funcionário cadastrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php
    mysqli_free_result($result);
    mysqli_close($conn);
    ?>
</body>
</html>