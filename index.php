<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\DocumentController;
use App\Controllers\RuleController;
use App\Services\Auth;
use App\System\Container;
use App\System\Database;
use App\System\Router;

$config = require __DIR__ . '/config.php';

$database = new Database(
	host: $config['db']['host'],
	port: (int)$config['db']['port'],
	name: $config['db']['name'],
	user: $config['db']['user'],
	password: $config['db']['password']
);

$container = Container::createInstance([
	'basePath' => static fn(): string => __DIR__ . '/',
	'templatePath' => static fn(): string => __DIR__ . '/templates/',
	Database::class => static fn(): Database => $database,
]);

// Auth guard: redirect to /login if not authenticated
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = '/' . ltrim((string)$uri, '/');

if (!Auth::isPublicRoute($uri)) {
	$auth = $container->get(Auth::class);
	if (!$auth->check()) {
		header('Location: /login');
		die();
	}
}

$router = new Router($container);
$router->add(AuthController::class);
$router->add(DashboardController::class);
$router->add(RuleController::class);
$router->add(DocumentController::class);
$router->dispatch();