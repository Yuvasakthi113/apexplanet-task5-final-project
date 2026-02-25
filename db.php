<?php
$conn = mysqli_connect("localhost", "root", "", "task_4db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>