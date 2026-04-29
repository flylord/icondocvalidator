<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;
use App\Models\ValidationResult;
use App\System\Database;

class ValidationResultRepository implements RepositoryInterface {

	public function __construct(private readonly Database $database) {
	}

	/**
	 * @param string[] $errors
	 * @throws \JsonException
	 */
	public function create(int $documentId, bool $isValid, array $errors): int {
		$pdo = $this->database->getConnection();
		$stmt = $pdo->prepare(
			'INSERT INTO validation_results (document_id, is_valid, errors) VALUES (:documentId, :isValid, :errors)'
		);
		$stmt->execute([
			':documentId' => $documentId,
			':isValid' => $isValid ? 1 : 0,
			':errors' => json_encode($errors, JSON_THROW_ON_ERROR),
		]);

		return (int)$pdo->lastInsertId();
	}

	public function findByDocumentId(int $documentId): ?ValidationResult {
		$stmt = $this->database->getConnection()->prepare(
			'SELECT is_valid, errors FROM validation_results WHERE document_id = :documentId ORDER BY id DESC LIMIT 1'
		);
		$stmt->execute([':documentId' => $documentId]);
		$row = $stmt->fetch();

		if ($row === false) {
			return null;
		}

		$errors = json_decode($row['errors'], true, 512, JSON_THROW_ON_ERROR);

		return new ValidationResult(
			isValid: (bool)$row['is_valid'],
			errors: $errors,
		);
	}
}