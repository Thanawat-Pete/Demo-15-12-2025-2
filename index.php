<?php
// index.php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'db.php';

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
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
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1>Product List</h1>
            <a href="create.php" class="btn btn-primary">+ New Product</a>
        </div>

        <?php if (count($products) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars($product['id']) ?></td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td>$<?= number_format($product['price'], 2) ?></td>
                            <td><?= htmlspecialchars(mb_strimwidth($product['description'], 0, 50, "...")) ?></td>
                            <td><?= date('Y-m-d H:i', strtotime($product['created_at'])) ?></td>
                            <td class="actions">
                                <a href="edit.php?id=<?= $product['id'] ?>" class="btn btn-primary"
                                    style="padding: 5px 10px; font-size: 0.9rem;">Edit</a>
                                <a href="delete.php?id=<?= $product['id'] ?>" class="btn btn-danger"
                                    style="padding: 5px 10px; font-size: 0.9rem;"
                                    onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; margin-top: 20px; color: #666;">No products found. Create one!</p>
        <?php endif; ?>
    </div>

</body>

</html>