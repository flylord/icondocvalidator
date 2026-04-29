<?php
declare(strict_types=1);
$pageTitle = 'Validation Result';
require __DIR__ . '/../layout.php';
?>

<h1>Validation Result</h1>

<div class="card">
    <p>
        <strong>Tenant:</strong> <?= htmlspecialchars($tenant->username) ?><br>
        <strong>Title:</strong> <?= htmlspecialchars($document->title) ?><br>
        <strong>Document ID:</strong> <?= $document->id ?><br>
        <strong>Status:</strong>
        <?php if ($result->isValid): ?>
            <span class="badge badge-pass">PASS</span>
        <?php else: ?>
            <span class="badge badge-fail">FAIL</span>
        <?php endif; ?>
    </p>

    <?php if (!empty($result->errors)): ?>
        <h2>Errors</h2>
        <ul>
            <?php foreach ($result->errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<p>
    <a href="/documents/submit" class="btn">Submit Another</a>
    <a href="/" class="btn" style="background:#7f8c8d;">Back to Users</a>
</p>

<?php require __DIR__ . '/../layout_footer.php'; ?>
