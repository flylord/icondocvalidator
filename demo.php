<?php

declare(strict_types=1);

/**
 * Integration Script - Document Validation Demo
 *
 * Demonstrates the core object model without any database or infrastructure.
 * Run: php demo.php
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Document;
use App\Rules\MaxDocumentSizeRule;
use App\Rules\MinWordCountRule;
use App\Rules\ProhibitedWordsRule;
use App\Rules\RequiredMetadataFieldsRule;
use App\Services\DocumentValidator;

// --- 1. Create several validation rules (simulating a tenant's configuration) ---

$tenantRules = [
    new MaxDocumentSizeRule(['maxLength' => 200]),
    new RequiredMetadataFieldsRule(['fields' => ['author', 'version']]),
    new ProhibitedWordsRule(['words' => ['spam', 'confidential']]),
    new MinWordCountRule(['minWords' => 5]),
];

echo "=== Tenant Rules ===\n";
foreach ($tenantRules as $rule) {
    echo "  - {$rule->getName()}\n";
}

// --- 2. Create a validator ---

$validator = new DocumentValidator();

// --- 3. Validate a passing document ---

echo "\n=== Document 1: Valid Document ===\n";

$doc1 = new Document(
    id: 1,
    tenantId: 1,
    title: 'Quarterly Report',
    content: 'This document contains a proper quarterly report with enough words.',
    metadata: ['author' => 'Jane', 'version' => '1.0'],
);

$result1 = $validator->validate($doc1, $tenantRules);

echo "  Valid: " . ($result1->isValid ? 'YES' : 'NO') . "\n";
echo "  Errors: " . (count($result1->errors) === 0 ? 'none' : '') . "\n";
foreach ($result1->errors as $error) {
    echo "    - {$error}\n";
}

// --- 4. Validate a failing document (multiple errors) ---

echo "\n=== Document 2: Fails Multiple Rules ===\n";

$doc2 = new Document(
    id: 2,
    tenantId: 1,
    title: 'Bad Document',
    content: 'This spam is confidential',
    metadata: ['author' => 'Bob'],
);

$result2 = $validator->validate($doc2, $tenantRules);

echo "  Valid: " . ($result2->isValid ? 'YES' : 'NO') . "\n";
echo "  Errors:\n";
foreach ($result2->errors as $error) {
    echo "    - {$error}\n";
}

// --- 5. Validate with empty content (edge case) ---

echo "\n=== Document 3: Empty Content ===\n";

$doc3 = new Document(
    id: 3,
    tenantId: 1,
    title: 'Empty',
    content: '',
    metadata: ['author' => 'Alice', 'version' => '2.0'],
);

$result3 = $validator->validate($doc3, $tenantRules);

echo "  Valid: " . ($result3->isValid ? 'YES' : 'NO') . "\n";
echo "  Errors:\n";
foreach ($result3->errors as $error) {
    echo "    - {$error}\n";
}

// --- 6. Validate with no rules (tenant has none configured) ---

echo "\n=== Document 4: No Rules Configured ===\n";

$doc4 = new Document(
    id: 4,
    tenantId: 2,
    title: 'Anything Goes',
    content: 'spam spam spam',
    metadata: [],
);

$result4 = $validator->validate($doc4, []);

echo "  Valid: " . ($result4->isValid ? 'YES' : 'NO') . "\n";
echo "  Errors: " . (count($result4->errors) === 0 ? 'none' : '') . "\n";

// --- 7. Demonstrate fail-fast config validation ---

echo "\n=== Invalid Rule Config (fail-fast) ===\n";

try {
    new MaxDocumentSizeRule(['maxLength' => -5]);
} catch (\App\Exceptions\InvalidRuleConfigException $e) {
    echo "  Caught: {$e->getMessage()}\n";
}

try {
    new RequiredMetadataFieldsRule([]);
} catch (\App\Exceptions\InvalidRuleConfigException $e) {
    echo "  Caught: {$e->getMessage()}\n";
}

echo "\nDone.\n";
