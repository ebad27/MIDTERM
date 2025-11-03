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
    <title>Members - Gym Management System</title>
    <link rel="stylesheet" href="../assets/css/fitness-theme.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="../welcome.php" style="color: #fff; text-decoration: none;">Gym Management System</a></h1>
            <nav>
                <span>Admin Portal</span>
                <a href="../logout.php" class="btn btn-small btn-logout">Logout</a>
            </nav>
        </div>
    </header>

    <section class="dashboard">
        <div class="container">
            <div class="page-header">
                <h2>Members List</h2>
                <div class="actions">
                    <a href="add_member.php" class="btn btn-primary">Add New Member</a>
                    <a href="../admin_search.php" class="btn btn-outline">Search All Records</a>
                    <a href="../welcome.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>

            <div class="data-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Role</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM members";
                        $result = mysqli_query($conn, $sql);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row["id"] . "</td>";
                                echo "<td>" . $row["name"] . "</td>";
                                echo "<td>" . $row["email"] . "</td>";
                                echo "<td>" . ($row["phone"] ? $row["phone"] : "-") . "</td>";
                                echo "<td>" . ($row["address"] ? substr($row["address"], 0, 30) : "-") . "</td>";
                                echo "<td>" . $row["role"] . "</td>";
                                echo "<td>" . $row["created_at"] . "</td>";
                                echo "<td class='action-links'>";
                                echo "<a href='edit_member.php?id=" . $row["id"] . "' class='edit-link'>Edit</a>";
                                echo "<a href='delete_member.php?id=" . $row["id"] . "' class='delete-link' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' style='text-align: center;'>No members found</td></tr>";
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

