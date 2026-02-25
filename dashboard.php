<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['username']; ?>!</h2>

<a href="logout.php">Logout</a><br><br>

<a href="add_post.php">Add New Post</a><br><br>

<hr>

<h3>Your Posts:</h3>

<?php
$sql = "SELECT * FROM posts ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<h4>" . $row['title'] . "</h4>";
        echo "<p>" . $row['content'] . "</p>";
        echo "<a href='delete.php?id=" . $row['id'] . "'>Delete</a>";
        echo "<hr>";
    }
} else {
    echo "No posts available.";
}
?>

</body>
</html>