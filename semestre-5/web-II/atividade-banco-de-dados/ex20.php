<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>CRUD Alunos</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .sucesso { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 10px; }
        .erro { background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 10px; }
        form { margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Cadastrar Aluno</h2>
    <form method="POST">
        Nome: <input type="text" name="nome" required><br><br>
        Idade: <input type="number" name="idade" required><br><br>
        <button type="submit" name="cadastrar">Cadastrar</button>
    </form>

    <h2>Lista de Alunos</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Idade</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($alunos as $aluno): ?>
            <tr>
                <td><?= $aluno['id'] ?></td>
                <td><?= htmlspecialchars($aluno['nome']) ?></td>
                <td><?= $aluno['idade'] ?></td>
                <td>
                    <a href="editar.php?id=<?= $aluno['id'] ?>">Editar</a>
                    <a href="index.php?deletar=<?= $aluno['id'] ?>" onclick="return confirm('Confirma exclusão?')">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
