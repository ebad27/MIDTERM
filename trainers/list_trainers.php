<?php
session_start();
include '../db.php';

if (!isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainers - Gym Management System</title>
    <link rel="stylesheet" href="../assets/css/fitness-theme.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="../welcome.php" style="color: #fff; text-decoration: none;">Gym Management System</a></h1>
            <nav>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <span>Admin Portal</span>
                <?php else: ?>
                    <span>Member Portal</span>
                <?php endif; ?>
                <a href="../logout.php" class="btn btn-small btn-logout">Logout</a>
            </nav>
        </div>
    </header>

    <section class="dashboard">
        <div class="container">
            <div class="page-header">
                <h2>Trainers List</h2>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                <div class="actions">
                    <a href="add_trainer.php" class="btn btn-primary">Add New Trainer</a>
                    <a href="../welcome.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
                <?php else: ?>
                <div class="actions">
                    <a href="../welcome.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
                <?php endif; ?>
            </div>

            <div class="data-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Specialty</th>
                            <th>Fee (PKR)</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Created At</th>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                            <th>Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM trainers";
                        $result = mysqli_query($conn, $sql);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row["id"] . "</td>";
                                echo "<td>" . $row["name"] . "</td>";
                                echo "<td>" . $row["specialty"] . "</td>";
                                echo "<td>" . ($row["fee"] ? number_format($row["fee"], 0) : "0") . " PKR</td>";
                                echo "<td>" . $row["phone"] . "</td>";
                                echo "<td>" . $row["email"] . "</td>";
                                echo "<td>" . $row["created_at"] . "</td>";
                                if ($_SESSION['role'] == 'admin') {
                                    echo "<td class='action-links'>";
                                    echo "<a href='edit_trainer.php?id=" . $row["id"] . "' class='edit-link'>Edit</a>";
                                    echo "<a href='delete_trainer.php?id=" . $row["id"] . "' class='delete-link' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
                                    echo "</td>";
                                }
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='" . ($_SESSION['role'] == 'admin' ? '7' : '6') . "' style='text-align: center;'>No trainers found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Gym Management System. All rights reserved.</p>
        </div>
    </footer>
    <script defer src="../assets/js/fitness-theme.js"></script>
</body>
</html>

