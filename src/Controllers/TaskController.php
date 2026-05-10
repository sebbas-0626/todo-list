<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Models/Task.php';

class TaskController {
    private Task $task;

    public function __construct() {
        $this->task = new Task();
    }

    // CRUD Methods  get /api/tasks trae todas las tareas, get /api/tasks/{id} trae una tarea por id, post /api/tasks crea una nueva tarea, put /api/tasks/{id} actualiza una tarea existente y delete /api/tasks/{id} elimina una tarea
    public function index(): void {
        $tasks = $this->task->all();
        jsonResponse($tasks);
    }

    // GET /api/tasks/{id}
    public function show(int $id): void {
        $task = $this->task->find($id);
        if (!$task) {
            jsonResponse(['error' => '😒Tarea no encontrada'], 404);
        }
        jsonResponse($task);
    }

    // POST /api/tasks el metodo store recibe los datos de la nueva tarea en formato JSON, valida que el título no esté vacío y luego crea la tarea usando el modelo Task. Si el título está vacío, devuelve un error 400.
    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['title'])) {
            jsonResponse(['error' => 'El título es requerido'], 400);
        }

        $task = $this->task->create($data);
        jsonResponse($task, 201);
    }

    // PUT /api/tasks/{id}
    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['title'])) {
            jsonResponse(['error' => 'El título es requerido'], 400);
        }

        $task = $this->task->update($id, $data);
        if (!$task) {
            jsonResponse(['error' => 'Tarea no encontrada'], 404);
        }
        jsonResponse($task);
    }

    // DELETE /api/tasks/{id}
    public function destroy(int $id): void {
        if (!$this->task->find($id)) {
            jsonResponse(['error' => 'Tarea no encontrada'], 404);
        }
        $this->task->delete($id);
        jsonResponse(['message' => 'Tarea eliminada']);
    }
}

// Helper function to send JSON responses
function jsonResponse(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
