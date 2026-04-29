<?php

declare(strict_types=1);

use App\Exceptions\InvalidRuleConfigException;
use App\Models\Document;
use App\Rules\ProhibitedWordsRule;

it('passes when content has no prohibited words', function (): void {
	$rule = new ProhibitedWordsRule(['words' => ['spam', 'banned']]);
	$result = $rule->validate(new Document(id: 1, tenantId: 1, title: 'Test', content: 'This is perfectly fine content', metadata: []));

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('fails when content contains one prohibited word', function (): void {
	$rule = new ProhibitedWordsRule(['words' => ['spam', 'banned']]);
	$result = $rule->validate(new Document(id: 1, tenantId: 1, title: 'Test', content: 'This message is spam', metadata: []));

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(1);
	expect($result->errors[0])->toBe('[ProhibitedWords] Content contains prohibited word: spam');
});

it('fails with multiple errors when content contains multiple prohibited words', function (): void {
	$rule = new ProhibitedWordsRule(['words' => ['spam', 'banned', 'blocked']]);
	$result = $rule->validate(new Document(id: 1, tenantId: 1, title: 'Test', content: 'This spam message is banned', metadata: []));

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(2);
	expect($result->errors[0])->toBe('[ProhibitedWords] Content contains prohibited word: spam');
	expect($result->errors[1])->toBe('[ProhibitedWords] Content contains prohibited word: banned');
});

it('matches prohibited words case-insensitively', function (): void {
	$rule = new ProhibitedWordsRule(['words' => ['spam']]);
	$result = $rule->validate(new Document(id: 1, tenantId: 1, title: 'Test', content: 'This is SPAM content', metadata: []));

	expect($result->isValid)->toBeFalse();
	expect($result->errors)->toHaveCount(1);
	expect($result->errors[0])->toBe('[ProhibitedWords] Content contains prohibited word: spam');
});

it('passes when blocklist is empty', function (): void {
	$rule = new ProhibitedWordsRule(['words' => []]);
	$result = $rule->validate(new Document(id: 1, tenantId: 1, title: 'Test', content: 'Any content at all', metadata: []));

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('passes when content is empty', function (): void {
	$rule = new ProhibitedWordsRule(['words' => ['spam', 'banned']]);
	$result = $rule->validate(new Document(id: 1, tenantId: 1, title: 'Test', content: '', metadata: []));

	expect($result->isValid)->toBeTrue();
	expect($result->errors)->toBe([]);
});

it('throws InvalidRuleConfigException when words key is missing', function (): void {
	new ProhibitedWordsRule([]);
})->throws(InvalidRuleConfigException::class);
