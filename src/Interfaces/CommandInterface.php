<?php

declare(strict_types=1);

namespace App\Interfaces;

interface CommandInterface {
	public function run(string ...$args): int;

	public function getName(): string;
}