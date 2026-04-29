<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class TenantNotFoundException extends RuntimeException {
	public static function withId(int $id): self {
		return new self(sprintf('Tenant with ID %d not found', $id));
	}
}
