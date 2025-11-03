<?php
session_start();
include '../db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $membership_type = $_POST['membership_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    
    if (empty($membership_type)) {
        $error = "Please select a membership type.";
    } else if (empty($start_date)) {
        $error = "Start date is required.";
    } else if (empty($end_date)) {
        $error = "End date is required.";
    } else {
       
        $date1 = new DateTime($start_date);
        $date2 = new DateTime($end_date);
        $duration_months = $date1->diff($date2)->m;
        
        $price = 0;
        if ($membership_type == "Silver") {
            $price = 2000;
        } else if ($membership_type == "Gold") {
            $price = 5000;
        } else if ($membership_type == "Platinum") {
            $price = 10000;
        }
        
        $description = "Membership Type: " . $membership_type . " | Start: " . $start_date . " | End: " . $end_date;
        
        $sql = "INSERT INTO memberships (membership_type, plan_name, duration_months, price, description) VALUES ('$membership_type', '$membership_type Membership', $duration_months, $price, '$description')";

        if (mysqli_query($conn, $sql)) {
            $message = "Membership plan added successfully!";
            header("Location: list_plans.php");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Membership Plan - Gym Management System</title>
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

    <section class="signup-section">
        <div class="container">
            <div class="content-section">
                <div class="page-header">
                    <h2>Add Membership Plan</h2>
                    <div class="actions">
                        <a href="list_plans.php" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="membership_type">Membership Type</label>
                        <select id="membership_type" name="membership_type" required>
                            <option value="">Select Membership Type</option>
                            <option value="Silver">Silver - 2000 PKR</option>
                            <option value="Gold">Gold - 5000 PKR</option>
                            <option value="Platinum">Platinum - 10000 PKR</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="start_date">Start Date</label>
                        <input type="date" id="start_date" name="start_date" required>
                    </div>

                    <div class="form-group">
                        <label for="end_date">End Date</label>
                        <input type="date" id="end_date" name="end_date" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Add Plan</button>
                </form>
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

