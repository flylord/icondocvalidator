<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;
use App\Models\Document;
use App\System\Database;

class DocumentRepository implements RepositoryInterface {

	public function __construct(private readonly Database $database) {
	}

	/**
	 * @param array<string, mixed> $metadata
	 * @throws \JsonException
	 */
	public function create(int $tenantId, string $title, string $content, array $metadata): Document {
		$pdo = $this->database->getConnection();
		$stmt = $pdo->prepare(
			'INSERT INTO documents (tenant_id, title, content, metadata) VALUES (:tenantId, :title, :content, :metadata)'
		);
		$stmt->execute([
			':tenantId' => $tenantId,
			':title' => $title,
			':content' => $content,
			':metadata' => json_encode($metadata, JSON_THROW_ON_ERROR),
		]);

		$id = (int)$pdo->lastInsertId();

		return new Document(id: $id, tenantId: $tenantId, title: $title, content: $content, metadata: $metadata);
	}

	/**
	 * @return Document[]
	 * @throws \JsonException
	 */
	public function findByTenantId(int $tenantId): array {
		$stmt = $this->database->getConnection()->prepare(
			'SELECT id, tenant_id, title, content, metadata FROM documents WHERE tenant_id = :tenantId ORDER BY id DESC'
		);
		$stmt->execute([':tenantId' => $tenantId]);
		return array_map(fn(array $row) => $this->hydrate($row), $stmt->fetchAll());
	}

	private function hydrate(array $row): Document {
		return new Document(
			id: (int)$row['id'],
			tenantId: (int)$row['tenant_id'],
			title: $row['title'],
			content: $row['content'],
			metadata: json_decode($row['metadata'], true, 512, JSON_THROW_ON_ERROR)
		);
	}
}