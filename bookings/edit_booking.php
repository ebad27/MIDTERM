<?php
session_start();
include '../db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";
$booking_data = null;


$id = $_GET['id'];
$sql = "SELECT * FROM bookings WHERE id=$id";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) == 1) {
    $booking_data = mysqli_fetch_assoc($result);
} else {
    $message = "Booking not found.";
}


$members_sql = "SELECT * FROM members WHERE role='member'";
$members_result = mysqli_query($conn, $members_sql);

$trainers_sql = "SELECT * FROM trainers";
$trainers_result = mysqli_query($conn, $trainers_sql);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id = $_POST['member_id'];
    $trainer_id = $_POST['trainer_id'];
    $booking_date = $_POST['booking_date'];
    $notes = $_POST['notes'];

    $sql = "UPDATE bookings SET member_id=$member_id, trainer_id=$trainer_id, booking_date='$booking_date', notes='$notes' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        $message = "Booking updated successfully!";
        header("Location: list_bookings.php");
        exit();
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking - Gym Management System</title>
    <link rel="stylesheet" href="../assets/css/fitness-theme.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="../welcome.php" style="color: #fff; text-decoration: none;">Gym Management System</a></h1>
            <nav>
                <span>Welcome, <?php echo $_SESSION['email']; ?></span>
                <a href="../logout.php" class="btn btn-small">Logout</a>
            </nav>
        </div>
    </header>

    <section class="signup-section">
        <div class="container">
            <div class="content-section">
                <div class="page-header">
                    <h2>Edit Booking</h2>
                    <div class="actions">
                        <a href="list_bookings.php" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <?php if ($booking_data): ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="member_id">Member</label>
                        <select id="member_id" name="member_id" required>
                            <option value="">Select Member</option>
                            <?php
                            if ($members_result && mysqli_num_rows($members_result) > 0) {
                                while($member = mysqli_fetch_assoc($members_result)) {
                                    $selected = ($member['id'] == $booking_data['member_id']) ? 'selected' : '';
                                    echo "<option value='" . $member['id'] . "' $selected>" . $member['name'] . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="trainer_id">Trainer</label>
                        <select id="trainer_id" name="trainer_id" required>
                            <option value="">Select Trainer</option>
                            <?php
                            if ($trainers_result && mysqli_num_rows($trainers_result) > 0) {
                                while($trainer = mysqli_fetch_assoc($trainers_result)) {
                                    $selected = ($trainer['id'] == $booking_data['trainer_id']) ? 'selected' : '';
                                    echo "<option value='" . $trainer['id'] . "' $selected>" . $trainer['name'] . " - " . $trainer['specialty'] . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="booking_date">Booking Date</label>
                        <input type="date" id="booking_date" name="booking_date" value="<?php echo $booking_data['booking_date']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes"><?php echo $booking_data['notes']; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Booking</button>
                </form>
                <?php endif; ?>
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

