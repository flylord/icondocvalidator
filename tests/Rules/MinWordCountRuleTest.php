<?php

declare(strict_types=1);

use App\Exceptions\InvalidRuleConfigException;
use App\Models\Document;
use App\Rules\MinWordCountRule;

it('passes when content has enough words', function (): void {
	$rule = new MinWordCountRule(['minWords' => 3]);
	$doc = new Document(id: 1, tenantId: 1, title: 'Test', content: 'one two three four', metadata: []);
	$result = $rule->validate($doc);

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('fails when content has fewer words than required', function (): void {
	$rule = new MinWordCountRule(['minWords' => 5]);
	$doc = new Document(id: 1, tenantId: 1, title: 'Test', content: 'only two', metadata: []);
	$result = $rule->validate($doc);

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(1);
	expect($result->errors[0])->toBe(
		'[MinWordCount] Document must contain at least 5 words (got 2)'
	);
});

it('fails for empty content when minWords is greater than zero', function (): void {
	$rule = new MinWordCountRule(['minWords' => 1]);
	$doc = new Document(id: 1, tenantId: 1, title: 'Test', content: '', metadata: []);
	$result = $rule->validate($doc);

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(1);
	expect($result->errors[0])->toBe(
		'[MinWordCount] Document must contain at least 1 words (got 0)'
	);
});

it('passes for any content when minWords is zero', function (): void {
	$rule = new MinWordCountRule(['minWords' => 0]);
	$doc = new Document(id: 1, tenantId: 1, title: 'Test', content: '', metadata: []);
	$result = $rule->validate($doc);

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('passes when content is exactly at the minimum word count', function (): void {
	$rule = new MinWordCountRule(['minWords' => 3]);
	$doc = new Document(id: 1, tenantId: 1, title: 'Test', content: 'one two three', metadata: []);
	$result = $rule->validate($doc);

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('throws InvalidRuleConfigException for negative minWords', function (): void {
	new MinWordCountRule(['minWords' => -1]);
})->throws(InvalidRuleConfigException::class);

it('throws InvalidRuleConfigException when minWords key is missing', function (): void {
	new MinWordCountRule([]);
})->throws(InvalidRuleConfigException::class);
