<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\ValidationRuleInterface;
use App\Models\Document;
use App\Models\ValidationResult;

class DocumentValidator {

	/**
	 * Run all rules against the document and merge results.
	 * No short-circuit - every rule runs even if earlier ones fail.
	 * Empty rules array returns a valid result.
	 *
	 * @param ValidationRuleInterface[] $rules
	 */
	public function validate(Document $document, array $rules): ValidationResult {
		$result = ValidationResult::pass();

		foreach ($rules as $rule) {
			$result = $result->merge($rule->validate($document));
		}

		return $result;
	}
}