<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;
use App\System\Database;

class ValidationRuleRepository implements RepositoryInterface {

	public function __construct(private Database $database) {
	}

	/**
	 * @return array<int, array{id: int, tenant_id: int, rule_type: string, config: array<string, mixed>}>
	 * @throws \JsonException
	 */
	public function findByTenantId(int $tenantId): array {
		$stmt = $this->database->getConnection()->prepare(
			'SELECT id, tenant_id, rule_type, config FROM validation_rules WHERE tenant_id = :tenantId ORDER BY id'
		);
		$stmt->execute([':tenantId' => $tenantId]);
		$rows = $stmt->fetchAll();

		return array_map(function (array $row): array {
			return [
				'id' => (int)$row['id'],
				'tenant_id' => (int)$row['tenant_id'],
				'rule_type' => $row['rule_type'],
				'config' => json_decode($row['config'], true, 512, JSON_THROW_ON_ERROR),
			];
		}, $rows);
	}

	/**
	 * @param array<string, mixed> $config
	 * @throws \JsonException
	 */
	public function create(int $tenantId, string $ruleType, array $config): int {
		$pdo = $this->database->getConnection();
		$stmt = $pdo->prepare(
			'INSERT INTO validation_rules (tenant_id, rule_type, config) VALUES (:tenantId, :ruleType, :config)'
		);
		$stmt->execute([
			':tenantId' => $tenantId,
			':ruleType' => $ruleType,
			':config' => json_encode($config, JSON_THROW_ON_ERROR),
		]);

		return (int)$pdo->lastInsertId();
	}

	public function delete(int $id): void {
		$stmt = $this->database->getConnection()->prepare('DELETE FROM validation_rules WHERE id = :id');
		$stmt->execute([':id' => $id]);
	}

	public function deleteByTenantId(int $tenantId): void {
		$stmt = $this->database->getConnection()->prepare('DELETE FROM validation_rules WHERE tenant_id = :tenantId');
		$stmt->execute([':tenantId' => $tenantId]);
	}
}