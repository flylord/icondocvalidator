<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant;
use App\Repositories\TenantRepository;

class Auth {

	private const SESSION_KEY = 'auth_tenant_id';

	/** @var string[] Routes accessible without login */
	private const PUBLIC_ROUTES = ['/login'];

	public function __construct(private readonly TenantRepository $tenantRepository) {
	}

	public function attempt(string $username, string $password): ?Tenant {
		$tenant = $this->tenantRepository->findByUsername($username);

		if ($tenant === null || !password_verify($password, $tenant->password)) {
			return null;
		}

		$_SESSION[self::SESSION_KEY] = $tenant->id;
		return $tenant;
	}

	public function logout(): void {
		unset($_SESSION[self::SESSION_KEY]);
		session_destroy();
	}

	public function tenant(): ?Tenant {
		$tenantId = $_SESSION[self::SESSION_KEY] ?? null;

		if ($tenantId === null) {
			return null;
		}

		try {
			return $this->tenantRepository->findById((int)$tenantId);
		} catch (\Exception) {
			unset($_SESSION[self::SESSION_KEY]);
			return null;
		}
	}

	public function check(): bool {
		return $this->tenant() !== null;
	}

	public static function isPublicRoute(string $uri): bool {
		return in_array($uri, self::PUBLIC_ROUTES, true);
	}
}