<?php
require_once 'config.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = valid_id($isPost ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));
$record = $id !== null ? find_package($pdo, $id) : null;

if ($record === null) {
    render_not_found($pdo);
}

$values = $record;
$errors = [];

if ($isPost) {
    [$submitted, $errors] = validate_package($_POST);
    $values = array_merge($record, $submitted);

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE packages SET package_name = :package_name, category = :category, price = :price, available_seats = :available_seats WHERE id = :id');
        $stmt->execute([
            'package_name' => $values['package_name'],
            'category' => $values['category'],
            'price' => $values['price'],
            'available_seats' => (int)$values['available_seats'],
            'id' => $id,
        ]);

        set_flash('Package record #' . $id . ' updated successfully.');
        redirect('index.php');
    }
}

render_header($pdo);
render_package_form($values, $errors, 'edit');
render_footer();
