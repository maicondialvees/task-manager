<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Repositories\TaskRepository;
use App\Models\Task;

$repo = new TaskRepository();

// 1. Processa o formulário de adicionar tarefa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['title'])) {
    $task = new Task(
        null,
        trim($_POST['title']),
        trim($_POST['description'] ?? ''),
        $_POST['task_date'] ?? date('Y-m-d'),
        isset($_POST['is_recurring']),
        'pending'
    );
    
    $repo->create($task);
    
    header('Location: index.php');
    exit;
}

// 2. Processa a ação de concluir tarefa
if (isset($_GET['complete'])) {
    $repo->complete((int)$_GET['complete']);
    header('Location: index.php');
    exit;
}

// 3. Processa a ação de arquivar tarefa
if (isset($_GET['archive'])) {
    $repo->archive((int)$_GET['archive']);
    // Redireciona de volta para a tela de onde veio
    $redirect = isset($_GET['view']) && $_GET['view'] === 'archived' ? 'index.php?view=archived' : 'index.php';
    header('Location: ' . $redirect);
    exit;
}

// 4. Processa a ação de restaurar tarefa
if (isset($_GET['restore'])) {
    $repo->restore((int)$_GET['restore']);
    header('Location: index.php?view=archived');
    exit;
}

// 5. Processa a ação de excluir tarefa permanentemente
if (isset($_GET['delete'])) {
    $repo->delete((int)$_GET['delete']);
    // NOVO: Verifica de onde veio para voltar para a tela certa
    $redirect = isset($_GET['view']) && $_GET['view'] === 'archived' ? 'index.php?view=archived' : 'index.php';
    header('Location: ' . $redirect);
    exit;
}

// 6. Verifica qual tela o usuário quer ver
$view = $_GET['view'] ?? 'dashboard';

if ($view === 'archived') {
    // Tela de Arquivados
    $archivedTasks = $repo->getArchived();
    require __DIR__ . '/../views/tasks/archived.php';
} else {
    // Tela Principal (Dashboard)
    
    // Pega o filtro da URL, se não tiver, o padrão é 'all'
    $filter = $_GET['filter'] ?? 'all';
    $startDate = null;
    $endDate = null;
    $today = date('Y-m-d');

    // Define as datas com base no filtro escolhido
    switch ($filter) {
        case 'today':
            $startDate = $today;
            $endDate = $today;
            break;
        case 'tomorrow':
            $tomorrow = date('Y-m-d', strtotime('+1 day'));
            $startDate = $tomorrow;
            $endDate = $tomorrow;
            break;
        case 'week':
            $startDate = $today;
            $endDate = date('Y-m-d', strtotime('+7 days'));
            break;
        default: // 'all' - sem filtro de data
            $startDate = null;
            $endDate = null;
            break;
    }

    // Busca as tarefas usando o filtro
    $tasks = $repo->all($startDate, $endDate);

    // Cálculo do Dashboard (Porcentagem)
    $totalTasks = count($tasks);
    $completedTasks = 0;

    foreach ($tasks as $t) {
        if ($t->status === 'completed') {
            $completedTasks++;
        }
    }

    $percentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

    require __DIR__ . '/../views/tasks/index.php';
}