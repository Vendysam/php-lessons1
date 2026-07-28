<?php
require_once 'config/db.php'?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Product Name</th>
            <th>Price</th>
            <th>Description</th>
        </tr>
        <?php 

        $stmt = $pdo -> query("SELECT * FROM products");
        $products  = $stmt ->fetchAll(PDO::FETCH_ASSOC);

        if (count($products) === 0){
               echo "<tr><td colspan='3'>No products yet!</td></tr>";

        }else{
            foreach($products as $product) { ?>
               
        <tr>
                <td><?= $product['product_name'] ?></td>
                <td><?= $product['price'] ?></td>
                <td><?= $product['description'] ?></td>
        </tr>
            <?php } 
        }?>
        
        
        
    
    </table>
</body>
</html>