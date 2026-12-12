<?php
require_once 'config.php';

$values = [
    'package_name' => '',
    'category' => '',
    'price' => '',
    'available_seats' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = validate_package($_POST);

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO packages (package_name, category, price, available_seats) VALUES (:package_name, :category, :price, :available_seats)');
        $stmt->execute([
            'package_name' => $values['package_name'],
            'category' => $values['category'],
            'price' => $values['price'],
            'available_seats' => (int)$values['available_seats'],
        ]);

        set_flash('Package record added successfully.');
        redirect('index.php');
    }
}

render_header($pdo);
render_package_form($values, $errors, 'create');
render_footer();
