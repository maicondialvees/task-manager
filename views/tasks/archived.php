<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Flow | Arquivados</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-base: #0a0a0a;
            --bg-surface: #121212;
            --bg-elevated: #1e1e1e;
            --border-color: #2a2a2a;
            --text-primary: #ededed;
            --text-secondary: #a1a1a1;
            --accent: #6366f1;
            --accent-hover: #4f46e5;
            --success: #10b981;
            --danger: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 20px;
            background-image: radial-gradient(circle at top right, rgba(99, 102, 241, 0.05), transparent 40%),
                              radial-gradient(circle at bottom left, rgba(16, 185, 129, 0.05), transparent 40%);
        }

        .container {
            width: 100%;
            max-width: 800px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        header { text-align: center; margin-bottom: 10px; }

        h1 {
            font-size: 2.5rem;
            font-weight: 700;
            letter-spacing: -0.05em;
            background: linear-gradient(to right, #fff, #a1a1a1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        /* --- NAVEGAÇÃO --- */
        .nav-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
            margin-bottom: -10px;
        }

        .nav-links a {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            padding-bottom: 5px;
            transition: all 0.2s;
        }

        .nav-links a:hover { color: var(--text-primary); }
        .nav-links a.active { color: var(--accent); border-bottom: 2px solid var(--accent); }

        /* --- CARDS GERAIS --- */
        .card {
            background: rgba(18, 18, 18, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
            margin-bottom: 25px;
        }

        h2 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 10px;
        }

        /* --- LISTA DE TAREFAS --- */
        .task-list { display: flex; flex-direction: column; gap: 12px; }
        
        .task-item {
            display: flex; align-items: center; justify-content: space-between;
            background-color: var(--bg-elevated); border: 1px solid var(--border-color);
            padding: 16px 20px; border-radius: 12px; transition: all 0.2s ease;
        }

        .task-content { display: flex; flex-direction: column; gap: 6px; }
        .task-title { font-size: 1rem; font-weight: 500; color: var(--text-secondary); text-decoration: line-through; }
        
        .task-meta { display: flex; align-items: center; gap: 10px; font-size: 0.8rem; color: var(--text-secondary); }

        .badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;
        }
        .badge.date { background: rgba(255, 255, 255, 0.05); color: var(--text-secondary); }

        /* --- AÇÕES --- */
        .actions { display: flex; gap: 8px; }
        
        .btn-action {
            display: flex; align-items: center; justify-content: center;
            width: 34px; height: 34px; border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color);
            color: var(--text-secondary); text-decoration: none; transition: all 0.2s ease;
        }
        
        .btn-action.restore:hover { background-color: var(--accent); color: white; border-color: var(--accent); }
        .btn-action.delete:hover { background-color: var(--danger); color: white; border-color: var(--danger); }

        .empty-state { text-align: center; padding: 40px 20px; color: var(--text-secondary); }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h1>Arquivados</h1>
            <p>Seu histórico de tarefas concluídas.</p>
            
            <div class="nav-links">
                <a href="index.php">Painel Principal</a>
                <a href="index.php?view=archived" class="active">Arquivados</a>
            </div>
        </header>

        <?php if (empty($archivedTasks)): ?>
            <div class="card">
                <div class="empty-state">
                    <p>Nenhuma tarefa arquivada ainda.</p>
                </div>
            </div>
        <?php else: ?>
            <?php 
            // Agrupar as tarefas pela data de conclusão (completed_at)
            $tasksByDate = [];
            foreach ($archivedTasks as $task) {
                // Se não tiver data de conclusão, usa a data de criação
                $date = $task->completed_at ? date('d/m/Y', strtotime($task->completed_at)) : 'Data Desconhecida';
                $tasksByDate[$date][] = $task;
            }
            ?>

            <?php foreach ($tasksByDate as $date => $tasks): ?>
                <div class="card">
                    <h2>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        Arquivadas em: <?= $date ?>
                    </h2>
                    
                    <div class="task-list">
                        <?php foreach ($tasks as $task): ?>
                            <div class="task-item">
                                <div class="task-content">
                                    <span class="task-title">
                                        <?= htmlspecialchars($task->title) ?>
                                    </span>
                                    
                                    <div class="task-meta">
                                        <span class="badge date">
                                            Data original: <?= date('d/m/Y', strtotime($task->task_date)) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="actions">
                                    <!-- Botão Restaurar -->
                                    <a href="?restore=<?= $task->id ?>" class="btn-action restore" title="Restaurar para o Painel">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                                    </a>
                                    
                                    <!-- Botão Excluir -->
                                    <a href="?delete=<?= $task->id ?>" class="btn-action delete" title="Excluir Permanentemente" onclick="return confirm('Tem certeza que deseja excluir esta tarefa permanentemente?');">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</body>
</html>