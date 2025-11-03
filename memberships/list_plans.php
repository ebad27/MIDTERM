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
    <title>Membership Plans - Gym Management System</title>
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
                <h2>Membership Plans</h2>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                <div class="actions">
                    <a href="add_plan.php" class="btn btn-primary">Add New Plan</a>
                    <a href="../welcome.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
                <?php else: ?>
                <div class="actions">
                    <a href="../welcome.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
                <?php endif; ?>
            </div>

            <div class="dashboard-grid">
                <?php
                $sql = "SELECT * FROM memberships";
                $result = mysqli_query($conn, $sql);

                if ($result && mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<div class='dashboard-card'>";
                        echo "<h3>" . ($row["membership_type"] ? $row["membership_type"] : $row["plan_name"]) . " Membership</h3>";
                        echo "<p><strong>Duration:</strong> " . $row["duration_months"] . " months</p>";
                        echo "<p><strong>Price:</strong> " . number_format($row["price"], 0) . " PKR</p>";
                        if (isset($row["description"]) && !empty($row["description"])) {
                            echo "<p>" . $row["description"] . "</p>";
                        }
                        if ($_SESSION['role'] == 'admin') {
                            echo "<div class='action-links' style='margin-top: 1rem;'>";
                            echo "<a href='edit_plan.php?id=" . $row["id"] . "' class='edit-link'>Edit</a>";
                            echo "<a href='delete_plan.php?id=" . $row["id"] . "' class='delete-link' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
                            echo "</div>";
                        }
                        echo "</div>";
                    }
                } else {
                    echo "<p>No membership plans available.</p>";
                }
                ?>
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

