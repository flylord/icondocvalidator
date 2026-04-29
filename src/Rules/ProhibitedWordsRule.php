<?php

declare(strict_types=1);

namespace App\Rules;

use App\Interfaces\ValidationRuleInterface;
use App\Exceptions\InvalidRuleConfigException;
use App\Models\Document;
use App\Models\ValidationResult;

class ProhibitedWordsRule implements ValidationRuleInterface {
	/** @var string[] */
	private readonly array $words;
	public const NAME = 'ProhibitedWords';
	public const TITLE = 'Prohibited Words';
	public const EXAMPLE = '{"words": ["spam", "test"]}';

	/**
	 * @param array{words?: mixed} $config
	 */
	public function __construct(array $config) {
		if (!array_key_exists('words', $config)) {
			throw InvalidRuleConfigException::missingKey(self::NAME, 'words');
		}

		if (!is_array($config['words'])) {
			throw InvalidRuleConfigException::invalidValue(
				self::NAME,
				'words',
				'must be an array of strings',
			);
		}

		foreach ($config['words'] as $word) {
			if (!is_string($word)) {
				throw InvalidRuleConfigException::invalidValue(
					self::NAME,
					'words',
					'all entries must be strings',
				);
			}
		}

		$this->words = array_values($config['words']);
	}

	public function validate(Document $document): ValidationResult {
		$errors = [];
		$contentLower = mb_strtolower($document->content);

		foreach ($this->words as $word) {
			$wordLower = mb_strtolower($word);

			if (str_contains($contentLower, $wordLower)) {
				$errors[] = "[ProhibitedWords] Content contains prohibited word: {$word}";
			}
		}

		if ($errors !== []) {
			return ValidationResult::fail(...$errors);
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