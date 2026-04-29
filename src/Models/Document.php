<?php

declare(strict_types=1);

namespace App\Models;

class Document {
	/**
	 * @param array<string, mixed> $metadata
	 */
	public function __construct(
		public readonly int    $id,
		public readonly int    $tenantId,
		public readonly string $title,
		public readonly string $content,
		public readonly array  $metadata
	) {
	}
}