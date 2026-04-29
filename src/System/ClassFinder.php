<?php

declare(strict_types=1);

namespace App\System;

use DirectoryIterator;
use IteratorIterator;

class ClassFinder {

	public function __construct(private readonly string $basePath) {
	}

	public function getClassesInNamespace(string $namespace): array {
		$classes = [];
		$namespaceDir = $this->getNamespaceDirectory($namespace);
		if (empty($namespaceDir)) {
			return $classes;
		}

		$dirList = new IteratorIterator(new DirectoryIterator($namespaceDir));
		foreach ($dirList as $file) {
			if ($file->isFile() && !$file->isDot()) {
				$class = '\\' . $namespace . '\\' . str_replace('.php', '', $file->getBasename());
				if (class_exists($class)) {
					$classes[] = $class;
				}
			}
		}

		return $classes;
	}

	private function getDefinedNamespaces(): array {
		$composerJsonPath = $this->basePath . 'composer.json';
		$composerConfig = json_decode(file_get_contents($composerJsonPath));

		//Apparently PHP doesn't like hyphens, so we use variable variables instead.
		$psr4 = "psr-4";
		return (array)$composerConfig->autoload->$psr4;
	}

	private function getNamespaceDirectory(string $namespace): string {
		$composerNamespaces = $this->getDefinedNamespaces();

		$namespaceFragments = explode('\\', $namespace);

		$nameSpaceDirectory = '';
		foreach ($composerNamespaces as $nsIndex => $nsDir) {
			if (str_starts_with($namespace, (string)$nsIndex)) {
				$nameSpaceDirectory = $nsDir;
				$namespaceFragments = array_filter($namespaceFragments, static function (string $fragment) use ($nsIndex): bool {
					return $fragment !== trim($nsIndex, '\\');
				});
			}
		}

		if (empty($nameSpaceDirectory)) {
			return '';
		}

		return realpath($this->basePath . $nameSpaceDirectory) . '/' . implode('/', $namespaceFragments);
	}

}