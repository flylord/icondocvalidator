<?php

declare(strict_types=1);

namespace App\Exceptions;

use InvalidArgumentException;

class InvalidRuleConfigException extends InvalidArgumentException {
	public static function missingKey(string $ruleName, string $key): self {
		return new self("[{$ruleName}] Missing required config key: {$key}");
	}

	public static function invalidValue(string $ruleName, string $key, string $reason): self {
		return new self("[{$ruleName}] Invalid value for '{$key}': {$reason}");
	}
}