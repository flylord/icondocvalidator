<?php

declare(strict_types=1);

use App\Exceptions\InvalidRuleConfigException;
use App\Models\Document;
use App\Rules\RequiredMetadataFieldsRule;

it('passes when all required fields are present in metadata', function (): void {
	$rule = new RequiredMetadataFieldsRule(['fields' => ['author', 'title']]);
	$result = $rule->validate(
		new Document(id: 1, tenantId: 1, title: 'Test', content: 'Some content', metadata: ['author' => 'Jane', 'title' => 'Doc'])
	);

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('fails when one required field is missing', function (): void {
	$rule = new RequiredMetadataFieldsRule(['fields' => ['author', 'title']]);
	$result = $rule->validate(
		new Document(id: 1, tenantId: 1, title: 'Test', content: 'Some content', metadata: ['author' => 'Jane'])
	);

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(1);
	expect($result->errors[0])->toBe('[RequiredMetadataFields] Missing required field: title');
});

it('fails with multiple errors when multiple required fields are missing', function (): void {
	$rule = new RequiredMetadataFieldsRule(['fields' => ['author', 'title', 'version']]);
	$result = $rule->validate(
		new Document(id: 1, tenantId: 1, title: 'Test', content: 'Some content', metadata: [])
	);

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(3);
	expect($result->errors[0])->toBe('[RequiredMetadataFields] Missing required field: author');
	expect($result->errors[1])->toBe('[RequiredMetadataFields] Missing required field: title');
	expect($result->errors[2])->toBe('[RequiredMetadataFields] Missing required field: version');
});

it('fails for each field when metadata is empty and fields are required', function (): void {
	$rule = new RequiredMetadataFieldsRule(['fields' => ['author', 'date']]);
	$result = $rule->validate(
		new Document(id: 1, tenantId: 1, title: 'Test', content: 'Some content', metadata: [])
	);

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(2);
	expect($result->errors[0])->toBe('[RequiredMetadataFields] Missing required field: author');
	expect($result->errors[1])->toBe('[RequiredMetadataFields] Missing required field: date');
});

it('passes when fields list is empty', function (): void {
	$rule = new RequiredMetadataFieldsRule(['fields' => []]);
	$result = $rule->validate(
		new Document(id: 1, tenantId: 1, title: 'Test', content: 'Some content', metadata: [])
	);

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('passes when metadata has extra fields beyond required', function (): void {
	$rule = new RequiredMetadataFieldsRule(['fields' => ['author']]);
	$result = $rule->validate(
		new Document(id: 1, tenantId: 1, title: 'Test', content: 'Some content', metadata: ['author' => 'Jane', 'extra' => 'value', 'another' => 123])
	);

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('throws InvalidRuleConfigException when fields key is missing from config', function (): void {
	new RequiredMetadataFieldsRule([]);
})->throws(InvalidRuleConfigException::class);
