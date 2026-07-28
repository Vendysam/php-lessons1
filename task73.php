<?php
require_once 'config/db.php';

$errors = [];
$success = "";

if($_SERVER["REQUEST_METHOD"] === 'POST') {
    $product_name = htmlspecialchars(trim($_POST['product_name']));
    $price = htmlspecialchars(trim($_POST['price']));
    $description = htmlspecialchars(trim($_POST['description']));
    


if(empty($product_name)){
    $errors[] = "Name is required";
}

if(empty($price)){
    $errors[] = "Price is required";
}

if(empty($description)){
    $errors[] = "Description is required";
}

if(empty($errors)){
   $stmt = $pdo->prepare("INSERT INTO producttask (product_name, price, description) VALUES(?, ?, ?)");
   $stmt->execute([$product_name, $price, $description]);
   $success = "Message sent successfully";
}
}

// Fetch all products
$stmt = $pdo->query("SELECT * FROM producttask");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if(!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error):?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <?php if($success): ?>
            <ul style="color: green;">
                <?=  $success?>
            </ul>
        <?php endif; ?>

        <form action="" method="post">
            <label for="">Product Name:</label>
             <input type="text" name="product_name" required><br><br>

    <label>Price:</label><br>
    <input type="number" name="price" required><br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea><br><br>

    <button type="submit">Send</button>


        </form>

        <form action="" method="get">
            
        </form>

          <hr>
    <h2>All Products</h2>

    <?php if(count($products) === 0): ?>
        <p>No products yet!</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
            <?php foreach($products as $product): ?>
                <tr>
                    <td><?= $product['product_name'] ?></td>
                    <td><?= $product['price'] ?></td>
                    <td><?= $product['description'] ?></td>
                    <td>
                    <form action="" method="get">
             <input type="text" name="product_name" value="iphone" required><br><br>

    
    <input type="number" name="price" value="3000" required><br><br>

    
    <textarea name="description"  required>Bold Red</textarea><br><br>



                        <button type="submit">
                            edit
                        </button>
                    </form>
                        
                </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>