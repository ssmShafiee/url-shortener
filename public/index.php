<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;

$config = require __DIR__ . '/../app/Config/config.php';

$router = new Router($config['base_url']);
$router->dispatch();
