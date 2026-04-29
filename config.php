<?php

declare(strict_types=1);

return [
	'db' => [
		'host' => getenv('DB_HOST') ?: 'db',
		'port' => getenv('DB_PORT') ?: '3306',
		'name' => getenv('DB_NAME') ?: 'iconplc_db',
		'user' => getenv('DB_USER') ?: 'iconplc_user',
		'password' => getenv('DB_PASSWORD') ?: 'iconplc_password',
	],
];