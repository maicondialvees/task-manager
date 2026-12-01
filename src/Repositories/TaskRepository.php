<?php

namespace App\Repositories;

use App\Database\Connection;
use App\Models\Task;
use PDO;

class TaskRepository
{
    private PDO $db;

    public function __construct()
    {
        // Pega a conexão com o banco de dados
        $this->db = Connection::get();
    }

        // Busca todas as tarefas (agora com filtro de data opcional)
    public function all(?string $startDate = null, ?string $endDate = null): array
    {
        $sql = "SELECT * FROM tasks WHERE status != 'archived'";
        $params = [];

        if ($startDate !== null) {
            $sql .= " AND task_date >= :start_date";
            $params[':start_date'] = $startDate;
        }

        if ($endDate !== null) {
            $sql .= " AND task_date <= :end_date";
            $params[':end_date'] = $endDate;
        }

        $sql .= " ORDER BY task_date ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        
        $tasks = [];
        foreach ($rows as $row) {
            $tasks[] = $this->hydrateTask($row);
        }
        return $tasks;
    }

    // Salva uma nova tarefa no banco
    public function create(Task $task): bool
    {
        $sql = "INSERT INTO tasks (title, description, task_date, is_recurring, status) 
                VALUES (:title, :description, :task_date, :is_recurring, :status)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':title' => $task->title,
            ':description' => $task->description,
            ':task_date' => $task->task_date,
            ':is_recurring' => $task->is_recurring ? 1 : 0,
            ':status' => $task->status
        ]);
    }

    // Marca uma tarefa como concluída e, se for diária, cria a do próximo dia
    public function complete(int $id): bool
    {
        // 1. Primeiro, busca a tarefa atual no banco
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return false; // Tarefa não encontrada
        }

        // --- TRAVA DE SEGURANÇA: Se já estiver concluída, não faz nada ---
        if ($row['status'] === 'completed') {
            return false; 
        }
        // ------------------------------------------------------------------

        // 2. Marca a tarefa atual como concluída
        $sqlUpdate = "UPDATE tasks SET status = 'completed', completed_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmtUpdate = $this->db->prepare($sqlUpdate);
        $stmtUpdate->execute([':id' => $id]);

        // 3. Se a tarefa for diária, cria uma nova para o dia seguinte
        if ($row['is_recurring'] == 1) {
            $amanha = date('Y-m-d', strtotime($row['task_date'] . ' +1 day'));

            $sqlInsert = "INSERT INTO tasks (title, description, task_date, is_recurring, status) 
                          VALUES (:title, :description, :task_date, :is_recurring, 'pending')";
            $stmtInsert = $this->db->prepare($sqlInsert);
            $stmtInsert->execute([
                ':title' => $row['title'],
                ':description' => $row['description'],
                ':task_date' => $amanha,
                ':is_recurring' => 1
            ]);
        }

        return true;
    }

    // Arquivar uma tarefa
    public function archive(int $id): bool
    {
        $sql = "UPDATE tasks SET status = 'archived' WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Buscar apenas tarefas arquivadas
    public function getArchived(): array
    {
        $stmt = $this->db->query("SELECT * FROM tasks WHERE status = 'archived' ORDER BY completed_at DESC");
        $rows = $stmt->fetchAll();
        
        $tasks = [];
        foreach ($rows as $row) {
            $tasks[] = $this->hydrateTask($row);
        }
        return $tasks;
    }

    // Restaurar uma tarefa (volta para pendente, pronta para ser concluída de novo)
    public function restore(int $id): bool
    {
        $sql = "UPDATE tasks SET status = 'pending', completed_at = NULL WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Excluir uma tarefa do banco de dados de vez
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM tasks WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Transforma uma linha do banco em um objeto Task
    private function hydrateTask(array $row): Task
    {
        return new Task(
            (int)$row['id'],
            $row['title'],
            $row['description'],
            $row['task_date'],
            (bool)$row['is_recurring'],
            $row['status'],
            $row['created_at'],
            $row['completed_at']
        );
    }
}