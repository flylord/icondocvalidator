<?php

declare(strict_types=1);

namespace App\Rules;

use App\Interfaces\ValidationRuleInterface;
use App\Exceptions\InvalidRuleConfigException;
use App\Models\Document;
use App\Models\ValidationResult;

class RequiredMetadataFieldsRule implements ValidationRuleInterface {
	/** @var string[] */
	private readonly array $fields;
	public const NAME = 'RequiredMetadataFields';
	public const TITLE = 'Required Metadata Fields';
	public const EXAMPLE = '{"fields": ["author", "version"]}';

	/**
	 * @param array{fields?: mixed} $config
	 */
	public function __construct(array $config) {
		if (!array_key_exists('fields', $config)) {
			throw InvalidRuleConfigException::missingKey(self::NAME, 'fields');
		}

		if (!is_array($config['fields'])) {
			throw InvalidRuleConfigException::invalidValue(
				self::NAME,
				'fields',
				'must be an array of strings',
			);
		}

		foreach ($config['fields'] as $field) {
			if (!is_string($field)) {
				throw InvalidRuleConfigException::invalidValue(
					self::NAME,
					'fields',
					'all entries must be strings',
				);
			}
		}

		$this->fields = array_values($config['fields']);
	}

	public function validate(Document $document): ValidationResult {
		$errors = [];

		foreach ($this->fields as $field) {
			if (!array_key_exists($field, $document->metadata)) {
				$errors[] = "[RequiredMetadataFields] Missing required field: {$field}";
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