<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\System\CommandManager;
use App\System\Container;
use App\System\Database;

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
	Database::class => static fn(): Database => $database,
]);

/* @var CommandManager $commandManager */
$commandManager = $container->get(CommandManager::class);
$commands = $commandManager->getCommandMap();

$arg = $argv[1] ?? null;

if ($arg === null || !isset($commands[$arg])) {
	echo "Usage: php console.php <command>\n";
	echo "Available commands:\n";
	foreach (array_keys($commands) as $cmd) {
		echo "  {$cmd}\n";
	}
	die(1);
}

$command = $container->get($commands[$arg]);
$extraArgs = array_slice($argv, 2);
die($command->run(...$extraArgs));