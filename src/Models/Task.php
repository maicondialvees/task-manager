<?php

namespace App\Models;

class Task
{
    public ?int $id;
    public string $title;
    public ?string $description;
    public string $task_date;
    public bool $is_recurring;
    public string $status;
    public ?string $created_at;
    public ?string $completed_at;

    public function __construct(
        ?int $id = null,
        string $title = "",
        ?string $description = null,
        string $task_date = "",
        bool $is_recurring = false,
        string $status = "pending",
        ?string $created_at = null,
        ?string $completed_at = null
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->task_date = $task_date;
        $this->is_recurring = $is_recurring;
        $this->status = $status;
        $this->created_at = $created_at;
        $this->completed_at = $completed_at;
    }

    // Método para verificar se a tarefa está concluída
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}