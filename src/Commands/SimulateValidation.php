<?php

declare(strict_types=1);

namespace App\Commands;

use App\Exceptions\TenantNotFoundException;
use App\Interfaces\CommandInterface;
use App\Models\Document;
use App\Repositories\TenantRepository;
use App\Repositories\ValidationRuleRepository;
use App\Services\DocumentValidator;
use App\Services\TenantRuleResolver;

class SimulateValidation implements CommandInterface {

	public const NAME = '--simulate';

	private const DOCS_PATH = __DIR__ . '/../../documents/test-documents.json';

	private const DEFAULT_RULES = [
		['MaxDocumentSize', ['maxLength' => 500]],
		['RequiredMetadataFields', ['fields' => ['author', 'version']]],
		['ProhibitedWords', ['words' => ['spam', 'test', 'confidential']]],
		['MinWordCount', ['minWords' => 5]],
	];

	public function __construct(
		private readonly TenantRepository         $tenantRepository,
		private readonly ValidationRuleRepository $ruleRepository,
		private readonly TenantRuleResolver       $ruleResolver,
		private readonly DocumentValidator        $validator,
	) {
	}

	public function run(string ...$args): int {
		$tenantId = $this->resolveTenant($args[0] ?? null);

		if ($tenantId === null) {
			return 1;
		}

		$count = max(1, (int)($args[1] ?? 10));

		$this->ensureRules($tenantId);
		$documents = $this->loadRandomDocuments($count);

		if ($documents === []) {
			echo "No documents found in " . self::DOCS_PATH . "\n";
			return 1;
		}

		$this->printTenantInfo($tenantId);
		$this->printRules($tenantId);
		$this->runValidation($tenantId, $documents);

		return 0;
	}

	private function resolveTenant(?string $arg): ?int {
		if ($arg !== null && $arg !== '') {
			$id = (int)$arg;

			try {
				$tenant = $this->tenantRepository->findById($id);
			} catch (TenantNotFoundException) {
				echo "Tenant with ID {$id} not found.\n";
				return null;
			}

			echo "Using existing tenant: {$tenant->username} (ID: {$tenant->id})\n";
			return $tenant->id;
		}

		$username = 'sim_' . bin2hex(random_bytes(4));
		$hash = password_hash('simulate', PASSWORD_BCRYPT);
		$tenant = $this->tenantRepository->create($username, $hash);

		echo "Created tenant: {$tenant->username} (ID: {$tenant->id})\n";
		return $tenant->id;
	}

	private function ensureRules(int $tenantId): void {
		$existing = $this->ruleRepository->findByTenantId($tenantId);

		if ($existing !== []) {
			echo "Tenant already has " . count($existing) . " rule(s), keeping them.\n";
			return;
		}

		foreach (self::DEFAULT_RULES as [$ruleType, $config]) {
			$this->ruleRepository->create($tenantId, $ruleType, $config);
		}

		echo "Assigned " . count(self::DEFAULT_RULES) . " default rules.\n";
	}

	/**
	 * @return array<int, array{name: string, content: string, metadata: array<string, mixed>}>
	 */
	private function loadRandomDocuments(int $count): array {
		if (!file_exists(self::DOCS_PATH)) {
			return [];
		}

		$all = json_decode(file_get_contents(self::DOCS_PATH), true, 512, JSON_THROW_ON_ERROR);
		shuffle($all);

		return array_slice($all, 0, min($count, count($all)));
	}

	private function printTenantInfo(int $tenantId): void {
		$tenant = $this->tenantRepository->findById($tenantId);

		echo "\n" . str_repeat('=', 60) . "\n";
		echo "  TENANT: {$tenant->username} (ID: {$tenant->id})\n";
		echo str_repeat('=', 60) . "\n";
	}

	private function printRules(int $tenantId): void {
		$rules = $this->ruleRepository->findByTenantId($tenantId);

		echo "\n  Active Rules:\n";
		foreach ($rules as $rule) {
			$config = json_encode($rule['config']);
			echo "    - {$rule['rule_type']}: {$config}\n";
		}
		echo "\n";
	}

	/**
	 * @param array<int, array{name: string, content: string, metadata: array<string, mixed>}> $documents
	 */
	private function runValidation(int $tenantId, array $documents): void {
		$rules = $this->ruleResolver->resolve($tenantId);
		$passed = 0;
		$failed = 0;

		foreach ($documents as $i => $raw) {
			$doc = new Document(
				id: $i + 1,
				tenantId: $tenantId,
				title: $raw['name'],
				content: $raw['content'],
				metadata: $raw['metadata'],
			);

			$result = $this->validator->validate($doc, $rules);

			$status = $result->isValid
				? "\033[32mPASS\033[0m"
				: "\033[31mFAIL\033[0m";
			$num = $i + 1;

			echo str_repeat('-', 60) . "\n";
			echo "  [{$num}] {$doc->title}\n";
			echo "      Content length: " . strlen($doc->content) . " chars, "
				. str_word_count($doc->content) . " words\n";
			echo "      Metadata keys: " . implode(', ', array_keys($doc->metadata) ?: ['(none)']) . "\n";
			echo "      Result: {$status}\n";

			if (!$result->isValid) {
				foreach ($result->errors as $error) {
					echo "        - {$error}\n";
				}
				$failed++;
			} else {
				$passed++;
			}
		}

		echo "\n" . str_repeat('=', 60) . "\n";
		echo "  SUMMARY: {$passed} passed, {$failed} failed out of " . count($documents) . " documents\n";
		echo str_repeat('=', 60) . "\n";
	}

	public function getName(): string {
		return self::NAME;
	}
}