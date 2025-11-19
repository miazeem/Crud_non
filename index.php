<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert</title>
</head>
<body>

<?php include 'db.php'; ?>

<?php
// CREATE
if (isset($_POST['submit'])) {

    $name  = $_POST['name'];
    $email = $_POST['email'];

    $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";

    if (mysqli_query($conn, $sql)) {
        echo "Record inserted!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Add User</h2>
<form action="" method="POST">

    <label for="">Name:</label>
    <input type="text" name="name"><br><br>
    <label for="">Email:</label>
    <input type="email" name="email"><br><br>


    <button type="submit" name="submit">Save</button>
</form>

<hr>

<h2>All Users</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
    </tr>

    <?php
    $sql    = "SELECT * FROM users";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) :
    ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['name']; ?></td>
        <td><?= $row['email']; ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id']; ?>" >Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table> 
</body>
</html>