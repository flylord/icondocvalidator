<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Document Validation Platform') ?></title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; padding: 0; background: #f5f5f5; color: #333; }
        nav { background: #2c3e50; padding: 1rem 2rem; display: flex; gap: 1.5rem; align-items: center; }
        nav a { color: #ecf0f1; text-decoration: none; font-weight: 500; }
        nav a:hover { text-decoration: underline; }
        nav .brand { font-size: 1.1rem; font-weight: 700; margin-right: 1rem; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        h1 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 4px; overflow: hidden; }
        th, td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid #e0e0e0; }
        th { background: #f8f9fa; font-weight: 600; }
        .btn { display: inline-block; padding: 0.5rem 1rem; background: #3498db; color: #fff; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; font-size: 0.9rem; }
        .btn:hover { background: #2980b9; }
        .btn-success { background: #27ae60; }
        .btn-success:hover { background: #219a52; }
        form label { display: block; margin-bottom: 0.25rem; font-weight: 500; }
        form input, form select, form textarea { width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; font-size: 0.95rem; margin-bottom: 1rem; }
        form textarea { font-family: monospace; resize: vertical; }
        .alert { padding: 0.75rem 1rem; border-radius: 4px; margin-bottom: 1rem; }
        .alert-error { background: #fdecea; color: #b71c1c; border: 1px solid #f5c6cb; }
        .alert-success { background: #e8f5e9; color: #1b5e20; border: 1px solid #c8e6c9; }
        .card { background: #fff; border-radius: 4px; padding: 1.5rem; margin-bottom: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .badge { display: inline-block; padding: 0.2rem 0.5rem; border-radius: 3px; font-size: 0.8rem; font-weight: 600; }
        .badge-pass { background: #e8f5e9; color: #1b5e20; }
        .badge-fail { background: #fdecea; color: #b71c1c; }
    </style>
</head>
<body>
    <nav>
        <span class="brand">DocValidator</span>
        <?php if (empty($hideNav)): ?>
            <?php $currentTenant = \App\System\Container::getInstance()->get(\App\Services\Auth::class)->tenant(); ?>
            <a href="/">Dashboard</a>
            <a href="/rules">Rules</a>
            <a href="/documents">Documents</a>
            <a href="/documents/submit">Validate Document</a>
            <span style="margin-left: auto; display: flex; align-items: center; gap: 0.75rem;">
                <span style="color: #bdc3c7; font-size: 0.85rem;">
                    <?= htmlspecialchars($currentTenant?->username ?? '') ?>
                </span>
                <form method="POST" action="/logout" style="margin: 0;">
                    <button type="submit" style="background: none; border: 1px solid #ecf0f1; color: #ecf0f1; padding: 0.3rem 0.7rem; border-radius: 4px; cursor: pointer; font-size: 0.85rem;">Logout</button>
                </form>
            </span>
        <?php endif; ?>
    </nav>
    <div class="container">
