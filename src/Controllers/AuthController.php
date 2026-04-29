<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Attributes\Route;
use App\Services\Auth;

class AuthController extends AbstractController {

	public function __construct(private readonly Auth $auth, public readonly string $templatePath) {
	}

	#[Route('GET', '/login')]
	public function showLogin(): void {
		if ($this->auth->check()) {
			$this->redirect('/');
		}

		$this->render('auth/login.php');
	}

	#[Route('POST', '/login')]
	public function login(): void {
		$username = trim($_POST['username'] ?? '');
		$password = $_POST['password'] ?? '';

		if ($username === '' || $password === '') {
			$this->redirectWithError('/login', 'Username and password are required.');
		}

		$tenant = $this->auth->attempt($username, $password);

		if ($tenant === null) {
			$this->redirectWithError('/login', 'Invalid username or password.');
		}

		$this->redirect('/');
	}

	#[Route('POST', '/logout')]
	public function logout(): void {
		$this->auth->logout();
		$this->redirect('/login');
	}
}