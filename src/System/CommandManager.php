<?php

declare(strict_types=1);

namespace App\System;

use App\Interfaces\CommandInterface;

class CommandManager {

	public function __construct(private readonly ClassFinder $classFinder) {
	}

	/**
	 * @return class-string<CommandInterface>[]
	 */
	public function commands(): array {
		$classes = $this->classFinder->getClassesInNamespace('App\\Commands');
		return array_filter($classes, static function (string $class): bool {
			return is_subclass_of($class, CommandInterface::class);
		});
	}

	/**
	 * @return array<string, class-string<CommandInterface>>
	 */
	public function getCommandMap(): array {
		$map = [];
		foreach ($this->commands() as $class) {
			if (defined("{$class}::NAME")) {
				$map[$class::NAME] = $class;
			}
		}
		return $map;
	}
}