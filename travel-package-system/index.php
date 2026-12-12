<?php
require_once 'config.php';

$stmt = $pdo->query('SELECT id, package_name, category, price, available_seats FROM packages ORDER BY id DESC');
$records = $stmt->fetchAll();

render_header($pdo, 'list');
?>
<section class="panel-card">
    <div class="panel-header"><h2 class="panel-title">Package Records</h2></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>ID</th><th>Package Name</th><th>Category</th><th>Price</th><th>Available Seats</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (!$records): ?>
                <tr><td colspan="6" class="empty-state">No records found</td></tr>
            <?php else: ?>
                <?php foreach ($records as $record): ?>
                <tr>
                    <td><span class="id-pill">#<?= h($record['id']) ?></span></td>
                    <td><strong><?= h($record['package_name']) ?></strong></td>
                    <td><?= h($record['category']) ?></td>
                    <td><?= h(number_format($record['price'], 2)) ?></td>
                    <td><span class="qty-badge <?= (int)$record['available_seats'] === 0 ? 'is-zero' : '' ?>"><?= h($record['available_seats']) ?></span></td>
                    <td class="actions-cell">
                        <a class="btn btn-sm" href="view.php?id=<?= h($record['id']) ?>">View</a>
                        <a class="btn btn-sm" href="edit.php?id=<?= h($record['id']) ?>">Edit</a>
                        <a class="btn btn-sm btn-danger-glow" href="delete.php?id=<?= h($record['id']) ?>">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php render_footer(); ?>
