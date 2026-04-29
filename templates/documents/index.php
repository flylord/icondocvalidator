<?php
declare(strict_types=1);
$pageTitle = 'Documents';
require __DIR__ . '/../layout.php';
?>

<h1>Documents</h1>

<?php if (empty($documents)): ?>
	<p>No documents yet.</p>
<?php else: ?>
	<table>
		<thead>
			<tr>
				<th>ID</th>
				<th>Title</th>
				<th>Status</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($documents as $doc): ?>
				<?php $result = $results[$doc->id] ?? null; ?>
				<tr>
					<td><?= $doc->id ?></td>
					<td><?= htmlspecialchars($doc->title) ?></td>
					<td>
						<?php if ($result === null): ?>
							<span class="badge">Pending</span>
						<?php elseif ($result->isValid): ?>
							<span class="badge badge-pass">PASS</span>
						<?php else: ?>
							<span class="badge badge-fail">FAIL</span>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php endif; ?>

<?php require __DIR__ . '/../layout_footer.php'; ?>