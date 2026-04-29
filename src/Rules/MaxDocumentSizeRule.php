<?php

declare(strict_types=1);

namespace App\Rules;

use App\Interfaces\ValidationRuleInterface;
use App\Exceptions\InvalidRuleConfigException;
use App\Models\Document;
use App\Models\ValidationResult;

class MaxDocumentSizeRule implements ValidationRuleInterface {
	private readonly int $maxLength;
	public const NAME = 'MaxDocumentSize';
	public const TITLE = 'Max Document Size';
	public const EXAMPLE = '{"maxLength": 1000}';

	/**
	 * @param array{maxLength?: mixed} $config
	 */
	public function __construct(array $config) {
		if (!array_key_exists('maxLength', $config)) {
			throw InvalidRuleConfigException::missingKey(self::NAME, 'maxLength');
		}

		if (!is_int($config['maxLength']) || $config['maxLength'] <= 0) {
			throw InvalidRuleConfigException::invalidValue(
				self::NAME,
				'maxLength',
				'must be a positive integer',
			);
		}

		$this->maxLength = $config['maxLength'];
	}

	public function validate(Document $document): ValidationResult {
		$length = strlen($document->content);

		if ($length > $this->maxLength) {
			return ValidationResult::fail(
				"[MaxDocumentSize] Content exceeds maximum length of {$this->maxLength} characters (got {$length})",
			);
		}

		return ValidationResult::pass();
	}

	public function getName(): string {
		return self::NAME;
	}

	public function getTitle(): string {
		return self::TITLE;
	}

	public function getExample(): string {
		return self::EXAMPLE;
	}
}