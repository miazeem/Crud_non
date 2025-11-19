<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit</title>
</head>
<body>
    <?php include 'db.php'; ?>

<?php
$id = $_GET['id'];

// Fetch user
$sql    = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row    = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $name  = $_POST['name'];
    $email = $_POST['email'];

    $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Edit User</h2>

<form method="POST">
    Name: <input type="text" name="name" value="<?= $row['name']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?= $row['email']; ?>"><br><br>
    <button type="submit" name="update">Update</button>

</form>

</body>
</html>
