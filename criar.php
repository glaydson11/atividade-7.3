<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Funcionário</title>
    
    <style>
        /* Estilos Globais */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Estilo do Título */
        h1 {
            color: #0056b3;
            margin-bottom: 30px;
        }

        /* Estilo do Formulário */
        form {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            display: flex;
            flex-direction: column;
            gap: 15px; /* Espaço entre os elementos do formulário */
        }

        /* Estilo das Labels e Inputs/Select */
        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block; /* Garante que a label ocupe sua própria linha */
            color: #555;
        }

        input[type="text"], 
        input[type="tel"], 
        input[type="email"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Inclui padding e borda no tamanho total */
        }

        /* Estilo do Botão Salvar */
        button[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }

        /* Estilo do Link Voltar */
        p a {
            color: #007bff;
            text-decoration: none;
            margin-top: 15px;
            display: block;
            text-align: center;
        }

        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Cadastrar Novo Funcionário</h1>

    <form action="salvar.php" method="post">
        
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <label for="telefone">Telefone:</label>
        <input type="tel" id="telefone" name="telefone" required>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required>

        <label for="cargo">Cargo:</label>
        <input type="text" id="cargo" name="cargo" required>

        <label for="turno">Turno:</label>
        <select id="turno" name="turno" required>
            <option value="">Selecione</option>
            <option value="Manhã">Manhã</option>
            <option value="Tarde">Tarde</option>
            <option value="Noite">Noite</option>
        </select>
        
        <button type="submit">💾 Salvar</button>
        <p><a href="index.php">⬅️ Voltar para Listagem</a></p>
    </form>
</body>
</html>