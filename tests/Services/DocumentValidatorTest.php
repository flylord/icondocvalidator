<?php

declare(strict_types=1);

use App\Models\Document;
use App\Rules\MaxDocumentSizeRule;
use App\Rules\MinWordCountRule;
use App\Rules\ProhibitedWordsRule;
use App\Rules\RequiredMetadataFieldsRule;
use App\Services\DocumentValidator;

function makeDoc(string $content = 'hello world', array $metadata = []): Document {
	return new Document(id: 1, tenantId: 1, title: 'Test', content: $content, metadata: $metadata);
}

it('returns valid result when rules array is empty', function (): void {
	$validator = new DocumentValidator();
	$result = $validator->validate(makeDoc(), []);

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('returns valid result when all rules pass', function (): void {
	$validator = new DocumentValidator();
	$rules = [
		new MaxDocumentSizeRule(['maxLength' => 1000]),
		new ProhibitedWordsRule(['words' => ['spam']]),
	];

	$result = $validator->validate(makeDoc('clean content'), $rules);

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('returns invalid result with all errors when all rules fail', function (): void {
	$validator = new DocumentValidator();
	$doc = makeDoc('x', []);

	$rules = [
		new MinWordCountRule(['minWords' => 10]),
		new RequiredMetadataFieldsRule(['fields' => ['author']]),
		new ProhibitedWordsRule(['words' => ['x']]),
	];

	$result = $validator->validate($doc, $rules);

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(3);
	expect($result->errors[0])->toContain('[MinWordCount]');
	expect($result->errors[1])->toContain('[RequiredMetadataFields]');
	expect($result->errors[2])->toContain('[ProhibitedWords]');
});

it('returns invalid result with only failing rules errors on mixed pass/fail', function (): void {
	$validator = new DocumentValidator();
	$doc = makeDoc('short', ['author' => 'Jane']);

	$rules = [
		new MaxDocumentSizeRule(['maxLength' => 1000]),
		new MinWordCountRule(['minWords' => 5]),
		new RequiredMetadataFieldsRule(['fields' => ['author']]),
		new ProhibitedWordsRule(['words' => ['nope']]),
	];

	$result = $validator->validate($doc, $rules);

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(1);
	expect($result->errors[0])->toBe(
		'[MinWordCount] Document must contain at least 5 words (got 1)'
	);
});

it('works with multiple rules of different types using real implementations', function (): void {
	$validator = new DocumentValidator();
	$doc = makeDoc(
		'This is a valid document with enough words for the test',
		['author' => 'Alice', 'version' => '1.0'],
	);

	$rules = [
		new MaxDocumentSizeRule(['maxLength' => 500]),
		new MinWordCountRule(['minWords' => 5]),
		new RequiredMetadataFieldsRule(['fields' => ['author', 'version']]),
		new ProhibitedWordsRule(['words' => ['spam', 'banned']]),
	];

	$result = $validator->validate($doc, $rules);

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('does not short-circuit: subsequent rules run even if the first fails', function (): void {
	$validator = new DocumentValidator();
	$doc = makeDoc('bad', []);

	$rules = [
		new MinWordCountRule(['minWords' => 100]),
		new RequiredMetadataFieldsRule(['fields' => ['author']]),
		new ProhibitedWordsRule(['words' => ['bad']]),
	];

	$result = $validator->validate($doc, $rules);

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(3);
	expect($result->errors[0])->toContain('[MinWordCount]');
	expect($result->errors[1])->toContain('[RequiredMetadataFields]');
	expect($result->errors[2])->toContain('[ProhibitedWords]');
});
