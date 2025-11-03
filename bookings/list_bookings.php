<?php
session_start();
include '../db.php';

if (!isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}


$user_id = null;
if ($_SESSION['role'] == 'member') {
    $sql_user = "SELECT id FROM members WHERE email='" . $_SESSION['email'] . "'";
    $result_user = mysqli_query($conn, $sql_user);
    if ($result_user && mysqli_num_rows($result_user) == 1) {
        $user_data = mysqli_fetch_assoc($result_user);
        $user_id = $user_data['id'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings - Gym Management System</title>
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
                <h2>Bookings</h2>
                <div class="actions">
                    <a href="add_booking.php" class="btn btn-primary">Add New Booking</a>
                    <a href="../welcome.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>

            <div class="data-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            <th>Trainer</th>
                            <th>Booking Date</th>
                            <th>Notes</th>
                            <th>Created At</th>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                            <th>Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($_SESSION['role'] == 'admin') {
                            $sql = "SELECT b.*, m.name as member_name, t.name as trainer_name 
                                    FROM bookings b 
                                    LEFT JOIN members m ON b.member_id = m.id 
                                    LEFT JOIN trainers t ON b.trainer_id = t.id";
                        } else {
                            $sql = "SELECT b.*, m.name as member_name, t.name as trainer_name 
                                    FROM bookings b 
                                    LEFT JOIN members m ON b.member_id = m.id 
                                    LEFT JOIN trainers t ON b.trainer_id = t.id
                                    WHERE b.member_id=$user_id";
                        }
                        
                        $result = mysqli_query($conn, $sql);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row["id"] . "</td>";
                                echo "<td>" . $row["member_name"] . "</td>";
                                echo "<td>" . $row["trainer_name"] . "</td>";
                                echo "<td>" . $row["booking_date"] . "</td>";
                                echo "<td>" . ($row["notes"] ? substr($row["notes"], 0, 50) : "-") . "</td>";
                                echo "<td>" . $row["created_at"] . "</td>";
                                if ($_SESSION['role'] == 'admin') {
                                    echo "<td class='action-links'>";
                                    echo "<a href='edit_booking.php?id=" . $row["id"] . "' class='edit-link'>Edit</a>";
                                    echo "<a href='delete_booking.php?id=" . $row["id"] . "' class='delete-link' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
                                    echo "</td>";
                                }
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='" . ($_SESSION['role'] == 'admin' ? '7' : '6') . "' style='text-align: center;'>No bookings found</td></tr>";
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

