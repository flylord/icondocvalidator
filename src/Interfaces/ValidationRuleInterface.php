<?php

declare(strict_types=1);

namespace App\Interfaces;

use App\Models\Document;
use App\Models\ValidationResult;

interface ValidationRuleInterface {
	public function validate(Document $document): ValidationResult;

	public function getName(): string;

	public function getTitle(): string;

	public function getExample(): string;

}