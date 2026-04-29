<?php

declare(strict_types=1);

namespace App\Controllers;

abstract class AbstractController {
	public readonly string $templatePath;

	/**
	 * @param array<string, mixed> $data
	 */
	protected function render(string $template, array $data = []): void {
		$data['error'] = $this->getFlash('error');
		$data['success'] = $this->getFlash('success');
		extract($data);
		require $this->templatePath . $template;
	}

	protected function redirect(string $url): never {
		header("Location: {$url}");
		die();
	}

	protected function redirectWithError(string $url, string $message): never {
		$_SESSION['_flash_error'] = $message;
		$this->redirect($url);
	}

	protected function redirectWithSuccess(string $url, string $message): never {
		$_SESSION['_flash_success'] = $message;
		$this->redirect($url);
	}

	private function getFlash(string $key): ?string {
		$sessionKey = "_flash_{$key}";
		$value = $_SESSION[$sessionKey] ?? null;
		unset($_SESSION[$sessionKey]);

		return $value;
	}
}