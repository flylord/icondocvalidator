<?php

declare(strict_types=1);

namespace App\System;

use App\Attributes\Route;
use ReflectionClass;

class Router {

	/** @var array<string, array<string, array{class: string, method: string}>> */
	private array $routes = [];

	public function __construct(private readonly Container $container) {
	}

	public function add(string $controllerClass): void {
		$reflection = new ReflectionClass($controllerClass);

		foreach ($reflection->getMethods() as $method) {
			$attributes = $method->getAttributes(Route::class);

			foreach ($attributes as $attribute) {
				$route = $attribute->newInstance();
				$httpMethod = strtoupper($route->method);
				$path = '/' . ltrim($route->path, '/');

				$this->routes[$httpMethod][$path] = [
					'class' => $controllerClass,
					'method' => $method->getName(),
				];
			}
		}
	}

	public function dispatch(): void {
		$httpMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
		$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
		$uri = '/' . ltrim((string)$uri, '/');

		if (!isset($this->routes[$httpMethod][$uri])) {
			http_response_code(404);
			echo '404 Not Found';
			return;
		}

		$route = $this->routes[$httpMethod][$uri];
		$controller = $this->container->get($route['class']);
		$controller->{$route['method']}();
	}
}