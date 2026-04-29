<?php

declare(strict_types=1);

use App\Exceptions\InvalidRuleConfigException;
use App\Interfaces\ValidationRuleInterface;
use App\Repositories\ValidationRuleRepository;
use App\Rules\MaxDocumentSizeRule;
use App\Rules\MinWordCountRule;
use App\Rules\ProhibitedWordsRule;
use App\Rules\RequiredMetadataFieldsRule;
use App\Services\TenantRuleResolver;
use App\System\RuleManager;

function stubRuleRepository(array $rulesPerTenant): ValidationRuleRepository {
	return new class ($rulesPerTenant) extends ValidationRuleRepository {
		public function __construct(private readonly array $rulesPerTenant) {
		}

		public function findByTenantId(int $tenantId): array {
			return $this->rulesPerTenant[$tenantId] ?? [];
		}
	};
}

function stubRuleManager(): RuleManager {
	return new class extends RuleManager {
		public function __construct() {
		}

		public function getRuleMap(): array {
			return [
				'MaxDocumentSize' => MaxDocumentSizeRule::class,
				'RequiredMetadataFields' => RequiredMetadataFieldsRule::class,
				'ProhibitedWords' => ProhibitedWordsRule::class,
				'MinWordCount' => MinWordCountRule::class,
			];
		}
	};
}

it('returns correct ValidationRuleInterface instances for a tenant with rules', function (): void {
	$repository = stubRuleRepository([
		1 => [
			['id' => 1, 'tenant_id' => 1, 'rule_type' => 'MaxDocumentSize', 'config' => ['maxLength' => 100]],
		],
	]);

	$resolver = new TenantRuleResolver($repository, stubRuleManager());
	$rules = $resolver->resolve(1);

	expect($rules)->toHaveCount(1);
	expect($rules[0])->toBeInstanceOf(ValidationRuleInterface::class);
	expect($rules[0])->toBeInstanceOf(MaxDocumentSizeRule::class);
});

it('returns empty array when tenant has no rules', function (): void {
	$repository = stubRuleRepository([]);

	$resolver = new TenantRuleResolver($repository, stubRuleManager());
	$rules = $resolver->resolve(99);

	expect($rules)->toBe([]);
});

it('throws InvalidRuleConfigException for unknown rule type', function (): void {
	$repository = stubRuleRepository([
		1 => [
			['id' => 5, 'tenant_id' => 1, 'rule_type' => 'nonexistent_rule', 'config' => ['foo' => 'bar']],
		],
	]);

	$resolver = new TenantRuleResolver($repository, stubRuleManager());
	$resolver->resolve(1);
})->throws(InvalidRuleConfigException::class, 'Unknown rule type: nonexistent_rule');

it('returns correct number of rule instances for multiple rules', function (): void {
	$repository = stubRuleRepository([
		2 => [
			['id' => 10, 'tenant_id' => 2, 'rule_type' => 'MaxDocumentSize', 'config' => ['maxLength' => 500]],
			['id' => 11, 'tenant_id' => 2, 'rule_type' => 'MinWordCount', 'config' => ['minWords' => 5]],
		],
	]);

	$resolver = new TenantRuleResolver($repository, stubRuleManager());
	$rules = $resolver->resolve(2);

	expect($rules)->toHaveCount(2);
	expect($rules[0])->toBeInstanceOf(MaxDocumentSizeRule::class);
	expect($rules[1])->toBeInstanceOf(MinWordCountRule::class);
});

it('resolves all four built-in rule types correctly', function (): void {
	$repository = stubRuleRepository([
		3 => [
			['id' => 20, 'tenant_id' => 3, 'rule_type' => 'MaxDocumentSize', 'config' => ['maxLength' => 200]],
			['id' => 21, 'tenant_id' => 3, 'rule_type' => 'RequiredMetadataFields', 'config' => ['fields' => ['author']]],
			['id' => 22, 'tenant_id' => 3, 'rule_type' => 'ProhibitedWords', 'config' => ['words' => ['spam']]],
			['id' => 23, 'tenant_id' => 3, 'rule_type' => 'MinWordCount', 'config' => ['minWords' => 3]],
		],
	]);

	$resolver = new TenantRuleResolver($repository, stubRuleManager());
	$rules = $resolver->resolve(3);

	expect($rules)->toHaveCount(4);
	expect($rules[0])->toBeInstanceOf(MaxDocumentSizeRule::class);
	expect($rules[1])->toBeInstanceOf(RequiredMetadataFieldsRule::class);
	expect($rules[2])->toBeInstanceOf(ProhibitedWordsRule::class);
	expect($rules[3])->toBeInstanceOf(MinWordCountRule::class);
});
