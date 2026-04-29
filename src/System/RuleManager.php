<?php

declare(strict_types=1);

namespace App\System;

use App\Interfaces\ValidationRuleInterface;

class RuleManager {

	public function __construct(private readonly ClassFinder $classFinder) {
	}

	/**
	 * @return class-string<ValidationRuleInterface>[]
	 */
	public function rules(): array {
		$classes = $this->classFinder->getClassesInNamespace('App\\Rules');
		return array_filter($classes, static function (string $class): bool {
			return is_subclass_of($class, ValidationRuleInterface::class);
		});
	}

	/**
	 * @return array<string, class-string<ValidationRuleInterface>>
	 */
	public function getRuleMap(): array {
		$map = [];
		foreach ($this->rules() as $class) {
			if (defined("{$class}::NAME")) {
				$map[$class::NAME] = $class;
			}
		}
		return $map;
	}

	/**
	 * @return array<string, string>
	 */
	public function getRuleTypes(): array {
		$types = [];
		foreach ($this->rules() as $class) {
			if (defined("{$class}::NAME") && defined("{$class}::TITLE")) {
				$types[$class::NAME] = $class::TITLE;
			}
		}
		return $types;
	}

	/**
	 * @return array<string, string>
	 */
	public function getRuleExamples(): array {
		$examples = [];
		foreach ($this->rules() as $class) {
			if (defined("{$class}::NAME") && defined("{$class}::EXAMPLE")) {
				$examples[$class::NAME] = $class::EXAMPLE;
			}
		}
		return $examples;
	}
}
