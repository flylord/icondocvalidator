<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Attributes\Route;
use App\Repositories\ValidationRuleRepository;
use App\Services\Auth;
use App\System\RuleManager;

class RuleController extends AbstractController {

	public function __construct(
		private readonly ValidationRuleRepository $ruleRepository,
		private readonly Auth                     $auth,
		private readonly RuleManager              $ruleManager,
		public readonly string                    $templatePath
	) {
	}

	#[Route('GET', '/rules')]
	public function index(): void {
		$tenant = $this->auth->tenant();

		$this->render('rules/index.php', [
			'rules' => $this->ruleRepository->findByTenantId($tenant->id),
			'ruleTypes' => $this->ruleManager->getRuleTypes(),
		]);
	}

	#[Route('GET', '/rules/configure')]
	public function configure(): void {
		$tenant = $this->auth->tenant();

		$existingRules = $this->ruleRepository->findByTenantId($tenant->id);
		$activeRules = [];
		foreach ($existingRules as $rule) {
			$activeRules[$rule['rule_type']] = $rule['config'];
		}

		$this->render('rules/configure.php', [
			'ruleTypes' => $this->ruleManager->getRuleTypes(),
			'ruleExamples' => $this->ruleManager->getRuleExamples(),
			'activeRules' => $activeRules,
		]);
	}

	#[Route('POST', '/rules/configure')]
	public function save(): void {
		$tenant = $this->auth->tenant();
		$ruleTypes = $this->ruleManager->getRuleTypes();
		$enabled = $_POST['enabled'] ?? [];
		$configs = $_POST['config'] ?? [];

		$this->ruleRepository->deleteByTenantId($tenant->id);

		foreach ($ruleTypes as $name => $title) {
			if (!isset($enabled[$name])) {
				continue;
			}

			$configJson = trim($configs[$name] ?? '{}');
			$config = json_decode($configJson, true);

			if (!is_array($config)) {
				$this->redirectWithError('/rules/configure', "Invalid JSON for {$title}.");
			}

			$this->ruleRepository->create($tenant->id, $name, $config);
		}

		$this->redirect('/rules');
	}
}