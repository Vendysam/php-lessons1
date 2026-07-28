<?php require_once 'config/db.php';



?>

<!DOCTYPE html>
<html>
<body>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
    </tr>

    <?php
    $stmt = $pdo->query("SELECT * FROM contacts");
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($contacts as $contact) {
    ?>
        <tr>
            <td><?= $contact['name'] ?></td>
            <td><?= $contact['email'] ?></td>
            <td><?= $contact['message'] ?></td>
        </tr>
    <?php } ?>

</table>

</body>
</html>
