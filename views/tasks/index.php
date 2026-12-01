<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Flow | Premium</title>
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
            --warning: #f59e0b;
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
            gap: 25px;
        }

        header { text-align: center; margin-bottom: 0px; }

        h1 {
            font-size: 2.5rem;
            font-weight: 700;
            letter-spacing: -0.05em;
            background: linear-gradient(to right, #fff, #a1a1a1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        header p { color: var(--text-secondary); font-size: 1rem; }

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

        /* --- FILTROS --- */
        .filter-bar {
            display: flex;
            background-color: var(--bg-surface);
            padding: 6px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            gap: 5px;
            margin-bottom: 10px;
        }

        .filter-btn {
            flex: 1;
            text-align: center;
            padding: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .filter-btn:hover {
            color: var(--text-primary);
            background-color: rgba(255, 255, 255, 0.03);
        }

        .filter-btn.active {
            background-color: var(--bg-elevated);
            color: var(--text-primary);
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        /* --- DASHBOARD --- */
        .dashboard-card {
            background: rgba(18, 18, 18, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 25px 30px;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .percentage-text { color: var(--accent); font-size: 1.2rem; }

        .progress-bg {
            width: 100%;
            height: 10px;
            background: var(--bg-elevated);
            border-radius: 5px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent), var(--success));
            border-radius: 5px;
            transition: width 0.8s ease-in-out;
        }

        .dashboard-footer {
            margin-top: 10px;
            font-size: 0.8rem;
            color: var(--text-secondary);
            text-align: right;
        }

        /* --- CARDS GERAIS --- */
        .card {
            background: rgba(18, 18, 18, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }

        h2 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* --- FORMULÁRIO --- */
        .form-grid { display: grid; grid-template-columns: 1fr; gap: 15px; }
        .input-group { display: flex; flex-direction: column; gap: 8px; }
        label { font-size: 0.85rem; font-weight: 500; color: var(--text-secondary); }

        input[type="text"], input[type="date"] {
            width: 100%;
            padding: 12px 16px;
            background-color: var(--bg-elevated);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-family: inherit;
            transition: all 0.2s ease;
            outline: none;
        }

        input[type="text"]:focus, input[type="date"]:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }

        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }

        .checkbox-wrapper { display: flex; align-items: center; gap: 10px; margin-top: 5px; cursor: pointer; }
        .checkbox-wrapper input[type="checkbox"] {
            appearance: none;
            width: 20px; height: 20px;
            background-color: var(--bg-elevated);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            cursor: pointer; position: relative; transition: all 0.2s ease;
        }
        .checkbox-wrapper input[type="checkbox"]:checked { background-color: var(--accent); border-color: var(--accent); }
        .checkbox-wrapper input[type="checkbox"]:checked::after {
            content: '✓'; position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%); color: white; font-size: 12px; font-weight: bold;
        }

        button[type="submit"] {
            width: 100%; padding: 14px; margin-top: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent-hover));
            color: white; border: none; border-radius: 8px;
            font-size: 1rem; font-weight: 600; cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }
        button[type="submit"]:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4); }

        /* --- LISTA DE TAREFAS --- */
        .task-list { display: flex; flex-direction: column; gap: 12px; }
        .task-item {
            display: flex; align-items: center; justify-content: space-between;
            background-color: var(--bg-elevated); border: 1px solid var(--border-color);
            padding: 16px 20px; border-radius: 12px; transition: all 0.2s ease;
        }
        .task-content { display: flex; flex-direction: column; gap: 6px; }
        .task-title { font-size: 1rem; font-weight: 500; }
        .task-title.completed { text-decoration: line-through; color: var(--text-secondary); }
        .task-meta { display: flex; align-items: center; gap: 10px; font-size: 0.8rem; color: var(--text-secondary); }

        .badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;
        }
        .badge.date { background: rgba(255, 255, 255, 0.05); color: var(--text-secondary); }
        .badge.daily { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .badge.success { background: rgba(16, 185, 129, 0.1); color: var(--success); }

        /* --- AÇÕES --- */
        .actions { display: flex; gap: 8px; }
        
        .btn-action {
            display: flex; align-items: center; justify-content: center;
            width: 34px; height: 34px; border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color);
            color: var(--text-secondary); text-decoration: none; transition: all 0.2s ease;
        }
        
        .btn-action.complete:hover { background-color: var(--success); color: white; border-color: var(--success); }
        .btn-action.archive:hover { background-color: var(--warning); color: white; border-color: var(--warning); }
        .btn-action.delete:hover { background-color: var(--danger); color: white; border-color: var(--danger); }

        .empty-state { text-align: center; padding: 40px 20px; color: var(--text-secondary); }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h1>Task Flow</h1>
            <p>Organize sua rotina com clareza e foco.</p>
            
            <div class="nav-links">
                <a href="index.php" class="active">Painel Principal</a>
                <a href="index.php?view=archived">Arquivados</a>
            </div>
        </header>

        <!-- Dashboard de Progresso -->
        <div class="dashboard-card">
            <div class="dashboard-header">
                <span>Progresso (<?= ucfirst($filter) ?>)</span>
                <span class="percentage-text"><?= $percentage ?>%</span>
            </div>
            <div class="progress-bg">
                <div class="progress-fill" style="width: <?= $percentage ?>%;"></div>
            </div>
            <div class="dashboard-footer">
                <?= $completedTasks ?> de <?= $totalTasks ?> tarefas concluídas
            </div>
        </div>

        <!-- BARRA DE FILTROS -->
        <div class="filter-bar">
            <a href="?filter=today" class="filter-btn <?= $filter === 'today' ? 'active' : '' ?>">Hoje</a>
            <a href="?filter=tomorrow" class="filter-btn <?= $filter === 'tomorrow' ? 'active' : '' ?>">Amanhã</a>
            <a href="?filter=week" class="filter-btn <?= $filter === 'week' ? 'active' : '' ?>">Esta Semana</a>
            <a href="?filter=all" class="filter-btn <?= $filter === 'all' ? 'active' : '' ?>">Todas</a>
        </div>

        <!-- Card de Adicionar Tarefa -->
        <div class="card">
            <h2>Nova Tarefa</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="input-group">
                        <label>Título da Tarefa</label>
                        <input type="text" name="title" placeholder="Ex: Finalizar relatório mensal" required>
                    </div>
                    
                    <div class="row">
                        <div class="input-group">
                            <label>Data</label>
                            <input type="date" name="task_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="input-group">
                            <label>Descrição (Opcional)</label>
                            <input type="text" name="description" placeholder="Detalhes adicionais...">
                        </div>
                    </div>

                    <label class="checkbox-wrapper">
                        <input type="checkbox" name="is_recurring">
                        <span>Repetir esta tarefa diariamente</span>
                    </label>
                </div>
                <button type="submit">Adicionar Tarefa</button>
            </form>
        </div>

        <!-- Card de Lista de Tarefas -->
        <div class="card">
            <h2>Suas Tarefas</h2>
            
            <div class="task-list">
                <?php if (empty($tasks)): ?>
                    <div class="empty-state">
                        <p>Nenhuma tarefa encontrada para este filtro.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <div class="task-item">
                            <div class="task-content">
                                <span class="task-title <?= $task->status === 'completed' ? 'completed' : '' ?>">
                                    <?= htmlspecialchars($task->title) ?>
                                </span>
                                
                                <div class="task-meta">
                                    <span class="badge date">
                                        <?= date('d/m/Y', strtotime($task->task_date)) ?>
                                    </span>
                                    
                                    <?php if ($task->is_recurring): ?>
                                        <span class="badge daily">Diária</span>
                                    <?php endif; ?>
                                    
                                    <?php if ($task->status === 'completed'): ?>
                                        <span class="badge success">Concluída</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="actions">
                                <?php if ($task->status !== 'completed'): ?>
                                    <!-- Botão de Concluir -->
                                    <a href="?complete=<?= $task->id ?>" class="btn-action complete" title="Marcar como concluída">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </a>
                                    
                                    <!-- NOVO: Botão de Excluir (para cancelar) -->
                                    <a href="?delete=<?= $task->id ?>" class="btn-action delete" title="Excluir Tarefa" onclick="return confirm('Tem certeza que deseja excluir esta tarefa? Se for diária, as proximas nao serao geradas.');">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </a>
                                <?php else: ?>
                                    <!-- Botão de Arquivar (se já estiver concluída) -->
                                    <a href="?archive=<?= $task->id ?>" class="btn-action archive" title="Arquivar tarefa">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="21 8 21 21 3 21 3 8"></polyline><rect x="1" y="3" width="22" height="5"></rect><line x1="10" y1="12" x2="14" y2="12"></line></svg>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>