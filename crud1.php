<?php require_once 'config/db.php'; ?>

<!DOCTYPE html>
<html>
<body>

<?php
// Handle delete
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->execute([$id]);
    echo "<p style='color:red;'>Contact deleted!</p>";
}

// Fetch all contacts
$stmt = $pdo->query("SELECT * FROM contacts");
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Action</th>
    </tr>
    <?php foreach ($contacts as $contact): ?>
        <tr>
            <td><?= $contact['name'] ?></td>
            <td><?= $contact['email'] ?></td>
            <td><?= $contact['message'] ?></td>
            <td>
                <a href="?delete_id=<?= $contact['id'] ?>" 
                   onclick="return confirm('Are you sure?')">
                   Delete
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>