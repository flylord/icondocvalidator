<?php
declare(strict_types=1);
$pageTitle = 'Validation Rules';
require __DIR__ . '/../layout.php';
?>

<h1>Validation Rules</h1>
<p><a href="/rules/configure" class="btn">Configure Rules</a></p>

<?php if (empty($rules)): ?>
	<p>No rules configured yet.</p>
<?php else: ?>
	<table>
		<thead>
			<tr>
				<th>ID</th>
				<th>Rule Type</th>
				<th>Config</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($rules as $rule): ?>
				<tr>
					<td><?= $rule['id'] ?></td>
					<td><?= htmlspecialchars($ruleTypes[$rule['rule_type']] ?? $rule['rule_type']) ?></td>
					<td><code><?= htmlspecialchars(json_encode($rule['config'], JSON_PRETTY_PRINT)) ?></code></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php endif; ?>

<?php require __DIR__ . '/../layout_footer.php'; ?>
