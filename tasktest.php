<?php
require_once 'config/db.php';


// $products = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $search = trim($_POST['search']);
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_name LIKE ?");    
    $stmt->execute(["%$search%"]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Search</title>
</head>
<body>
<h2>Search Products</h2>

<form method="POST" action="">
    <input
        type="text"
        name="search"
        placeholder="Enter product name..."
        required
    >
    <button type="submit">Search</button>
</form>
<br>
<?php if (!empty($products)): ?>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Price</th>
        <th>Description</th>
    </tr>

    <?php foreach ($products as $product): ?>

    <tr>
        <td><?= $product['id']; ?></td>
        <td><?= $product['product_name']; ?></td>
        <td><?= $product['price']; ?></td>
        <?= $product['description']; ?>
    </tr>

    <?php endforeach; ?>

</table>

<?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>

<p style="color:red;">No products found!</p>

<?php endif; ?>

</body>
</html>