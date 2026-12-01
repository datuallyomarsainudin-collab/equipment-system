<?php
// Equipment Information System - Datu Allyomar G. Sainudin
require_once 'config.php';

$errors = [];
$fields = ['equipment_name', 'brand', 'storage_location', 'quantity'];
$record = [
    'equipment_name' => '',
    'brand' => '',
    'storage_location' => '',
    'quantity' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $field) {
        $record[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
    }

    // Required fields (trimmed, so spaces only are rejected).
    if ($record['equipment_name'] === '') {
        $errors[] = 'Equipment Name is required.';
    } elseif (mb_strlen($record['equipment_name']) > 150) {
        $errors[] = 'Equipment Name must be at most 150 characters.';
    }
    if ($record['brand'] === '') {
        $errors[] = 'Brand is required.';
    } elseif (mb_strlen($record['brand']) > 100) {
        $errors[] = 'Brand must be at most 100 characters.';
    }
    if ($record['storage_location'] === '') {
        $errors[] = 'Storage Location is required.';
    } elseif (mb_strlen($record['storage_location']) > 50) {
        $errors[] = 'Storage Location must be at most 50 characters.';
    }
    if ($record['quantity'] === '') {
        $errors[] = 'Quantity is required.';
    }

    // Quantity: whole number, zero is valid. Check the text before saving
    // so decimals such as 1.5 and negatives such as -1 are rejected.
    if ($record['quantity'] !== '' && !preg_match('/^[0-9]{1,9}$/', $record['quantity'])) {
        $errors[] = 'Quantity must be a whole number greater than or equal to 0.';
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare('INSERT INTO equipment (equipment_name, brand, storage_location, quantity) VALUES (:equipment_name, :brand, :storage_location, :quantity)');
        $stmt->execute([
            ':equipment_name' => $record['equipment_name'],
            ':brand' => $record['brand'],
            ':storage_location' => $record['storage_location'],
            ':quantity' => (int)$record['quantity']
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Equipment</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 6px 10px; text-align: left; }
        .error { color: #b00020; }
        footer { margin-top: 30px; font-size: 0.85em; color: #555; }
    </style>
</head>
<body>
    <h1>Add Equipment</h1>

    <?php if (count($errors) > 0): ?>
        <ul class="error">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" novalidate>
        <label for="equipment_name">Equipment Name</label><br>
        <input type="text" id="equipment_name" name="equipment_name" maxlength="150" value="<?= htmlspecialchars($record['equipment_name'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="brand">Brand</label><br>
        <input type="text" id="brand" name="brand" maxlength="100" value="<?= htmlspecialchars($record['brand'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="storage_location">Storage Location</label><br>
        <input type="text" id="storage_location" name="storage_location" maxlength="50" value="<?= htmlspecialchars($record['storage_location'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="quantity">Quantity</label><br>
        <input type="number" id="quantity" name="quantity" min="0" step="1" value="<?= htmlspecialchars($record['quantity'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <button type="submit">Save</button>
        <a href="index.php">Cancel</a>
    </form>

    <footer>Prepared by Datu Allyomar G. Sainudin</footer>
</body>
</html>
