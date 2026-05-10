<?php

require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Controllers/TaskController.php';
require_once __DIR__ . '/../src/Routes/v1/api.php';
require_once __DIR__ . '/../config/database.php';

$router = new Router();

loadV1Routes($router);

$router->dispatch();
