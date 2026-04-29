<?php

declare(strict_types=1);

namespace App\System;

use PDO;
use PDOException;

class Database {

	private ?PDO $pdo = null;

	public function __construct(
		private readonly string $host,
		private readonly int    $port,
		private readonly string $name,
		private readonly string $user,
		private readonly string $password
	) {
	}

	public function getConnection(): PDO {
		if ($this->pdo === null) {
			$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $this->host, $this->port, $this->name);

			$this->pdo = new PDO($dsn, $this->user, $this->password, [
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
				PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
				PDO::ATTR_EMULATE_PREPARES => false,
			]);
		}

		return $this->pdo;
	}
}