<?php
// edit.php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

// Fetch existing data
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);

    if (empty($name) || empty($price)) {
        $error = "Name and Price are required.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $price, $description, $id]);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "Error updating product: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <nav style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <a href="home.html" class="btn">Home</a>
                <a href="index.php" class="btn btn-primary">Products</a>
                <a href="about.html" class="btn">About</a>
                <a href="contact.html" class="btn">Contact</a>
            </div>
            <div>
                <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?> | </span>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </nav>
        <a href="index.php" class="btn btn-back">&larr; Back to List</a>
        <h1>Edit Product</h1>

        <?php if ($error): ?>
            <div style="background: #ffeaa7; padding: 10px; border-radius: 5px; margin-bottom: 15px; color: #d63031;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
            </div>

            <div class="form-group">
                <label for="price">Price ($) *</label>
                <input type="number" id="price" name="price" step="0.01"
                    value="<?= htmlspecialchars($product['price']) ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description"
                    name="description"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update Product</button>
        </form>
    </div>

</body>

</html>