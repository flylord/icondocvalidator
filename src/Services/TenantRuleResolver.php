<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\ValidationRuleInterface;
use App\Exceptions\InvalidRuleConfigException;
use App\Repositories\ValidationRuleRepository;
use App\System\RuleManager;

class TenantRuleResolver {

	public function __construct(
		private readonly ValidationRuleRepository $ruleRepository,
		private readonly RuleManager              $ruleManager
	) {
	}

	/**
	 * @return ValidationRuleInterface[]
	 */
	public function resolve(int $tenantId): array {
		$rows = $this->ruleRepository->findByTenantId($tenantId);
		$ruleMap = $this->ruleManager->getRuleMap();
		$rules = [];

		foreach ($rows as $row) {
			$ruleType = $row['rule_type'];

			if (!isset($ruleMap[$ruleType])) {
				throw new InvalidRuleConfigException(
					"Unknown rule type: {$ruleType}"
				);
			}

			$className = $ruleMap[$ruleType];
			$rules[] = new $className($row['config']);
		}

		return $rules;
	}
}