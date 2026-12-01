<?php

require __DIR__ . '/vendor/autoload.php';

use App\Database\Connection;

try {
    // Pega a conexão com o banco
    $pdo = Connection::get();

    // Cria a tabela de tarefas
    $sql = "
        CREATE TABLE IF NOT EXISTS tasks (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT,
            task_date DATE NOT NULL,
            is_recurring INTEGER DEFAULT 0, -- 0 = normal, 1 = diária
            status TEXT DEFAULT 'pending',  -- pending, completed, archived
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            completed_at DATETIME
        );
    ";

    $pdo->exec($sql);
    echo "Banco de dados e tabelas criados com sucesso!\n";

} catch (Exception $e) {
    echo "Erro ao criar o banco: " . $e->getMessage() . "\n";
}