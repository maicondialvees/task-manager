<?php
// 1. Definimos o caminho do arquivo onde as tarefas serão salvas
$arquivo = __DIR__ . '/../tasks.json';

// 2. Verificamos se o arquivo existe. Se existir, lemos o conteúdo. Se não, criamos uma lista vazia.
$tarefas = file_exists($arquivo) ? json_decode(file_get_contents($arquivo), true) : [];

// 3. Verificamos se o formulário foi enviado (método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['titulo'])) {
    // Pega o título, tira os espaços em branco e protege contra códigos maliciosos
    $titulo = htmlspecialchars(trim($_POST['titulo']));
    
    // Cria uma nova tarefa com um ID único, o título e o status "não concluída"
    $tarefas[] = [
        'id' => uniqid(),
        'titulo' => $titulo,
        'concluida' => false
    ];
    
    // Salva a lista atualizada de volta no arquivo JSON (formatado bonitinho)
    file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));
    
    // Recarrega a página para não dar erro se o usuário apertar F5
    header('Location: index.php');
    exit;
}

// 4. Verificamos se o usuário clicou em "Concluir" (que vamos criar na tela)
if (isset($_GET['concluir'])) {
    $idParaConcluir = $_GET['concluir'];
    
    // Percorre todas as tarefas e marca a que tem o ID correspondente como concluída
    foreach ($tarefas as &$t) {
        if ($t['id'] === $idParaConcluir) {
            $t['concluida'] = true;
        }
    }
    
    file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Minha Lista de Tarefas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; }
        .tarefa { display: flex; justify-content: space-between; padding: 10px; border-bottom: 1px solid #ccc; }
        .concluida { text-decoration: line-through; color: #888; }
    </style>
</head>
<body>
    <h1>Minhas Tarefas</h1>

    <!-- Formulário para adicionar nova tarefa -->
    <form method="POST" action="index.php">
        <input type="text" name="titulo" required placeholder="O que precisa ser feito?" style="width: 70%; padding: 8px;">
        <button type="submit" style="padding: 8px;">Adicionar</button>
    </form>

    <hr>

    <!-- Lista de tarefas -->
    <div>
        <?php if (empty($tarefas)): ?>
            <p>Nenhuma tarefa cadastrada ainda. Adicione uma acima!</p>
        <?php else: ?>
            <?php foreach ($tarefas as $t): ?>
                <div class="tarefa">
                    <span class="<?= $t['concluida'] ? 'concluida' : '' ?>">
                        <?= $t['concluida'] ? '✅' : '⬜' ?> 
                        <?= $t['titulo'] ?>
                    </span>
                    
                    <?php if (!$t['concluida']): ?>
                        <a href="?concluir=<?= $t['id'] ?>" style="text-decoration: none;">Concluir</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>