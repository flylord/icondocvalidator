<?php
declare(strict_types=1);
$pageTitle = 'Configure Rules';
require __DIR__ . '/../layout.php';
?>

<h1>Configure Rules</h1>
<p>Enable the rules you want and provide their configuration as JSON.</p>

<?php if (!empty($error)): ?>
	<div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="/rules/configure">
	<?php foreach ($ruleTypes as $name => $title): ?>
		<?php $isActive = isset($activeRules[$name]); ?>
		<div class="card">
			<label style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem; font-weight: 600;">
				<input type="checkbox" name="enabled[<?= htmlspecialchars($name) ?>]" value="1"
					<?= $isActive ? 'checked' : '' ?>
					style="width: auto; margin: 0;">
				<?= htmlspecialchars($title) ?>
			</label>
			<textarea name="config[<?= htmlspecialchars($name) ?>]" rows="3"
					  style="font-family: monospace;"
					  placeholder="<?= htmlspecialchars($ruleExamples[$name] ?? '{}') ?>"><?= htmlspecialchars($isActive ? json_encode($activeRules[$name], JSON_PRETTY_PRINT) : ($ruleExamples[$name] ?? '{}')) ?></textarea>
		</div>
	<?php endforeach; ?>

	<button type="submit" class="btn btn-success">Save Rules</button>
</form>

<?php require __DIR__ . '/../layout_footer.php'; ?>
