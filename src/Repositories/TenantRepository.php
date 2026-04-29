<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Exceptions\TenantNotFoundException;
use App\Interfaces\RepositoryInterface;
use App\Models\Tenant;
use App\System\Database;

class TenantRepository implements RepositoryInterface {

	public function __construct(private readonly Database $database) {
	}

	public function findById(int $id): Tenant {
		$stmt = $this->database->getConnection()->prepare(
			'SELECT id, username, password FROM tenants WHERE id = :id'
		);
		$stmt->execute([':id' => $id]);
		$row = $stmt->fetch();

		if ($row === false) {
			throw TenantNotFoundException::withId($id);
		}

		return $this->hydrate($row);
	}

	public function create(string $username, string $hashedPassword): Tenant {
		$pdo = $this->database->getConnection();
		$stmt = $pdo->prepare(
			'INSERT INTO tenants (username, password) VALUES (:username, :password)'
		);
		$stmt->execute([
			':username' => $username,
			':password' => $hashedPassword,
		]);

		return $this->findById((int)$pdo->lastInsertId());
	}

	public function findByUsername(string $username): ?Tenant {
		$stmt = $this->database->getConnection()->prepare(
			'SELECT id, username, password FROM tenants WHERE username = :username'
		);
		$stmt->execute([':username' => $username]);
		$row = $stmt->fetch();

		if ($row === false) {
			return null;
		}

		return $this->hydrate($row);
	}

	private function hydrate(array $row): Tenant {
		return new Tenant(
			id: (int)$row['id'],
			username: $row['username'],
			password: $row['password'],
		);
	}
}