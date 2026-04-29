<?php

declare(strict_types=1);

namespace App\Commands;

use App\Interfaces\CommandInterface;
use App\System\Database;

class CreateTenant implements CommandInterface {

	public const NAME = '--create-tenant';

	public function __construct(private readonly Database $database) {
	}

	public function run(string ...$args): int {
		$username = $args[0] ?? '';
		$password = $args[1] ?? '';

		if ($username === '' || $password === '') {
			echo "Usage: --create-tenant <username> <password>\n";
			return 1;
		}

		$pdo = $this->database->getConnection();
		$hash = password_hash($password, PASSWORD_BCRYPT);
		$stmt = $pdo->prepare('INSERT IGNORE INTO tenants (username, password) VALUES (:u, :p)');
		$stmt->execute([':u' => $username, ':p' => $hash]);

		if ($stmt->rowCount() > 0) {
			echo "Tenant created.\n";
		} else {
			echo "Tenant already exists, skipping.\n";
		}

		echo "Username: {$username}\nPassword: {$password}\n";

		return 0;
	}

	public function getName(): string {
		return self::NAME;
	}
}