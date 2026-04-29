<?php

declare(strict_types=1);

namespace App\Models;

class ValidationResult {
	/**
	 * @param string[] $errors
	 */
	public function __construct(
		public readonly bool  $isValid,
		public readonly array $errors = []
	) {
	}

	public static function pass(): self {
		return new self(isValid: true);
	}

	public static function fail(string ...$errors): self {
		return new self(isValid: false, errors: array_values($errors));
	}

	public function merge(self $other): self {
		return new self(
			isValid: $this->isValid && $other->isValid,
			errors: array_merge($this->errors, $other->errors),
		);
	}
}