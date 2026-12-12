<?php
require_once 'config.php';

$id = valid_id($_GET['id'] ?? null);
$record = $id !== null ? find_package($pdo, $id) : null;

if ($record === null) {
    render_not_found($pdo);
}

render_header($pdo);
?>
<section class="panel-card">
    <div class="panel-header">
        <h2 class="panel-title">Package Record Details</h2>
        <span class="id-pill">ID #<?= h($record['id']) ?></span>
    </div>
    <div class="detail-grid">
        <div class="detail-item"><span class="detail-key">Record ID</span><span class="detail-val"><?= '#' . h($record['id']) ?></span></div>
        <div class="detail-item"><span class="detail-key">Package Name</span><span class="detail-val"><strong><?= h($record['package_name']) ?></strong></span></div>
        <div class="detail-item"><span class="detail-key">Category</span><span class="detail-val"><?= h($record['category']) ?></span></div>
        <div class="detail-item"><span class="detail-key">Price</span><span class="detail-val"><?= h(number_format($record['price'], 2)) ?></span></div>
        <div class="detail-item full-span"><span class="detail-key">Available Seats</span><span class="detail-val"><span class="qty-badge <?= (int)$record['available_seats'] === 0 ? 'is-zero' : '' ?>"><?= h($record['available_seats']) ?></span></span></div>
    </div>
    <div class="form-footer">
        <a class="btn btn-primary" href="edit.php?id=<?= h($record['id']) ?>">Edit</a>
        <a class="btn btn-danger-glow" href="delete.php?id=<?= h($record['id']) ?>">Delete</a>
        <a class="btn" href="index.php">Back</a>
    </div>
</section>
<?php render_footer(); ?>
