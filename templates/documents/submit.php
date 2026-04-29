<?php
declare(strict_types=1);
$pageTitle = 'Submit Document';
require __DIR__ . '/../layout.php';
?>

<h1>Submit Document for Validation</h1>

<?php if (!empty($error)): ?>
	<div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
	<form method="POST" action="/documents/validate">
		<label for="title">Title</label>
		<input type="text" id="title" name="title" required
			   placeholder="Document title">

		<label for="content">Document Content</label>
		<textarea id="content" name="content" rows="8"
				  placeholder="Enter document content..."></textarea>

		<label for="metadata">Metadata (JSON)</label>
		<textarea id="metadata" name="metadata" rows="4"
				  placeholder='{"author": "John", "version": "1.0"}'>{}</textarea>

		<button type="submit" class="btn btn-success">Validate</button>
	</form>
</div>

<?php require __DIR__ . '/../layout_footer.php'; ?>
