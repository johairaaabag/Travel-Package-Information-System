<?php
require_once 'config.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = valid_id($isPost ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));
$record = $id !== null ? find_package($pdo, $id) : null;

if ($record === null) {
    render_not_found($pdo);
}

if ($isPost) {
    $stmt = $pdo->prepare('DELETE FROM packages WHERE id = :id');
    $stmt->execute(['id' => $id]);

    set_flash('Package record deleted successfully.');
    redirect('index.php');
}

render_header($pdo);
?>
<section class="panel-card">
    <div class="panel-header">
        <h2 class="panel-title">Confirm Delete Package Record</h2>
        <span class="id-pill">ID #<?= h($record['id']) ?></span>
    </div>
    <div class="confirm-panel">
        <p class="confirm-lead">Are you sure you want to delete this package record? This action cannot be undone.</p>
        <div class="confirm-summary">
            <div class="confirm-box-item"><span class="detail-key">Package Name</span><span class="detail-val"><?= h($record['package_name']) ?></span></div>
            <div class="confirm-box-item"><span class="detail-key">Category</span><span class="detail-val"><?= h($record['category']) ?></span></div>
        </div>
    </div>
    <form method="post">
        <input type="hidden" name="id" value="<?= h($record['id']) ?>">
        <div class="form-footer">
            <button type="submit" class="btn btn-danger-glow">Confirm Delete</button>
            <a class="btn" href="index.php">Cancel</a>
        </div>
    </form>
</section>
<?php render_footer(); ?>
