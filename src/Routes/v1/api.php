<?php

require_once __DIR__ . '/../../Controllers/TaskController.php';

function loadV1Routes(Router $router): void {
    $controller = new TaskController();

    $router->get('/api/v1/tasks', fn() => $controller->index());
    $router->get('/api/v1/tasks/{id}', fn($params) => $controller->show((int) $params['id']));
    $router->post('/api/v1/tasks', fn() => $controller->store());
    $router->put('/api/v1/tasks/{id}', fn($params) => $controller->update((int) $params['id']));
    $router->delete('/api/v1/tasks/{id}', fn($params) => $controller->destroy((int) $params['id']));
}
