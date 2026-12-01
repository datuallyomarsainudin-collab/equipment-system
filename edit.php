<?php
// Equipment Information System - Datu Allyomar G. Sainudin
require_once 'config.php';

$errors = [];
$fields = ['equipment_name', 'brand', 'storage_location', 'quantity'];

// Read the ID from the hidden input on POST, or from the link on GET.
$rawId = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM equipment WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

if ($record && $_SERVER['REQUEST_METHOD'] === 'POST') {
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
        $stmt = $pdo->prepare('UPDATE equipment SET
            equipment_name = :equipment_name,
            brand = :brand,
            storage_location = :storage_location,
            quantity = :quantity
            WHERE id = :id');
        $stmt->execute([
            ':equipment_name' => $record['equipment_name'],
            ':brand' => $record['brand'],
            ':storage_location' => $record['storage_location'],
            ':quantity' => (int)$record['quantity'],
            ':id' => $id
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
    <title>Edit Equipment</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 6px 10px; text-align: left; }
        .error { color: #b00020; }
        footer { margin-top: 30px; font-size: 0.85em; color: #555; }
    </style>
</head>
<body>
<?php if (!$record): ?>
    <h1>Record not found</h1>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h1>Edit Equipment</h1>
    <p>ID: <?= (int)$record['id'] ?></p>

    <?php if (count($errors) > 0): ?>
        <ul class="error">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" novalidate>
        <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">
        <label for="equipment_name">Equipment Name</label><br>
        <input type="text" id="equipment_name" name="equipment_name" maxlength="150" value="<?= htmlspecialchars($record['equipment_name'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="brand">Brand</label><br>
        <input type="text" id="brand" name="brand" maxlength="100" value="<?= htmlspecialchars($record['brand'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="storage_location">Storage Location</label><br>
        <input type="text" id="storage_location" name="storage_location" maxlength="50" value="<?= htmlspecialchars($record['storage_location'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="quantity">Quantity</label><br>
        <input type="number" id="quantity" name="quantity" min="0" step="1" value="<?= htmlspecialchars($record['quantity'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <button type="submit">Save Changes</button>
        <a href="index.php">Cancel</a>
    </form>
<?php endif; ?>

    <footer>Prepared by Datu Allyomar G. Sainudin</footer>
</body>
</html>
