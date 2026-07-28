<?php
require_once 'config/db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $search = htmlspecialchars(trim($_POST['search']));

    $search = "%" . $searchterm . "%";

    

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="POST" action="">
    <input type="text" name="search" placeholder="Search products...">
    <button type="submit">Search</button>
</form>
</body>
</html>