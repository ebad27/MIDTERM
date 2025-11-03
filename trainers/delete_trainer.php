<?php
session_start();
include '../db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$sql = "DELETE FROM trainers WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: list_trainers.php?msg=deleted");
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}

mysqli_close($conn);
?>

