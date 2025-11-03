<?php
session_start();
include '../db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";
$plan_data = null;


$id = $_GET['id'];
$sql = "SELECT * FROM memberships WHERE id=$id";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) == 1) {
    $plan_data = mysqli_fetch_assoc($result);
} else {
    $message = "Plan not found.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $plan_name = $_POST['plan_name'];
    $duration_months = $_POST['duration_months'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $sql = "UPDATE memberships SET plan_name='$plan_name', duration_months=$duration_months, price=$price, description='$description' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        $message = "Plan updated successfully!";
        header("Location: list_plans.php");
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
    <title>Edit Membership Plan - Gym Management System</title>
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
                    <h2>Edit Membership Plan</h2>
                    <div class="actions">
                        <a href="list_plans.php" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <?php if ($plan_data): ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="plan_name">Plan Name</label>
                        <input type="text" id="plan_name" name="plan_name" value="<?php echo $plan_data['plan_name']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="duration_months">Duration (Months)</label>
                        <input type="number" id="duration_months" name="duration_months" value="<?php echo $plan_data['duration_months']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="price">Price ($)</label>
                        <input type="number" step="0.01" id="price" name="price" value="<?php echo $plan_data['price']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" required><?php echo $plan_data['description']; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Plan</button>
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

