<?php

declare(strict_types=1);

namespace App\Rules;

use App\Interfaces\ValidationRuleInterface;
use App\Exceptions\InvalidRuleConfigException;
use App\Models\Document;
use App\Models\ValidationResult;

class MinWordCountRule implements ValidationRuleInterface {
	private readonly int $minWords;
	public const NAME = 'MinWordCount';
	public const TITLE = 'Min Word Count';
	public const EXAMPLE = '{"minWords": 10}';

	/**
	 * @param array{minWords?: mixed} $config
	 */
	public function __construct(array $config) {
		if (!array_key_exists('minWords', $config)) {
			throw InvalidRuleConfigException::missingKey(self::NAME, 'minWords');
		}

		if (!is_int($config['minWords']) || $config['minWords'] < 0) {
			throw InvalidRuleConfigException::invalidValue(
				self::NAME,
				'minWords',
				'must be a non-negative integer',
			);
		}

		$this->minWords = $config['minWords'];
	}

	public function validate(Document $document): ValidationResult {
		$wordCount = str_word_count($document->content);

		if ($wordCount < $this->minWords) {
			return ValidationResult::fail(
				"[MinWordCount] Document must contain at least {$this->minWords} words (got {$wordCount})",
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