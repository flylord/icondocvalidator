<?php

declare(strict_types=1);

use App\Exceptions\InvalidRuleConfigException;
use App\Models\Document;
use App\Rules\MaxDocumentSizeRule;

function makeDocument(string $content = '', array $metadata = []): Document {
	return new Document(id: 1, tenantId: 1, title: 'Test', content: $content, metadata: $metadata);
}

it('passes when content is within the limit', function (): void {
	$rule = new MaxDocumentSizeRule(['maxLength' => 100]);
	$result = $rule->validate(makeDocument('Hello world'));

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('fails when content exceeds the limit', function (): void {
	$rule = new MaxDocumentSizeRule(['maxLength' => 10]);
	$result = $rule->validate(makeDocument('This content is way too long'));

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(1);
	expect($result->errors[0])->toBe(
		'[MaxDocumentSize] Content exceeds maximum length of 10 characters (got 28)'
	);
});

it('passes with empty content for any positive maxLength', function (): void {
	$rule = new MaxDocumentSizeRule(['maxLength' => 1]);
	$result = $rule->validate(makeDocument(''));

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('passes when content is exactly at the limit', function (): void {
	$rule = new MaxDocumentSizeRule(['maxLength' => 5]);
	$result = $rule->validate(makeDocument('abcde'));

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('fails when content is one character over the limit', function (): void {
	$rule = new MaxDocumentSizeRule(['maxLength' => 5]);
	$result = $rule->validate(makeDocument('abcdef'));

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(1);
	expect($result->errors[0])->toBe(
		'[MaxDocumentSize] Content exceeds maximum length of 5 characters (got 6)'
	);
});

it('throws InvalidRuleConfigException for zero maxLength', function (): void {
	new MaxDocumentSizeRule(['maxLength' => 0]);
})->throws(InvalidRuleConfigException::class);

it('throws InvalidRuleConfigException for negative maxLength', function (): void {
	new MaxDocumentSizeRule(['maxLength' => -5]);
})->throws(InvalidRuleConfigException::class);

it('throws InvalidRuleConfigException when maxLength key is missing', function (): void {
	new MaxDocumentSizeRule([]);
})->throws(InvalidRuleConfigException::class);
