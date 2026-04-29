<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Attributes\Route;

class DashboardController extends AbstractController {

	public function __construct(public readonly string $templatePath) {
	}

	#[Route('GET', '/')]
	public function index(): void {
		$this->render('dashboard/index.php');
	}
}