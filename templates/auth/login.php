<?php
declare(strict_types=1);
$pageTitle = 'Login';
$hideNav = true;
require __DIR__ . '/../layout.php';
?>

<div style="max-width: 400px; margin: 4rem auto;">
    <h1>Login</h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="/login">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn btn-success" style="width: 100%;">Login</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layout_footer.php'; ?>
