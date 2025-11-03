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
    $name = $_POST['name'];
    $specialty = $_POST['specialty'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

   
    if (empty($name)) {
        $error = "Name is required.";
    } else {
        
        $name_valid = true;
        for ($i = 0; $i < strlen($name); $i++) {
            $char = $name[$i];
            if (!($char >= 'a' && $char <= 'z') && !($char >= 'A' && $char <= 'Z') && $char != ' ') {
                $name_valid = false;
                break;
            }
        }
        if (!$name_valid) {
            $error = "Name must contain only letters and spaces.";
        } else if (empty($specialty)) {
            $error = "Specialty is required.";
        } else if (empty($phone)) {
            $error = "Phone is required.";
        } else {
            
            $phone_valid = true;
            for ($i = 0; $i < strlen($phone); $i++) {
                $char = $phone[$i];
                if (!($char >= '0' && $char <= '9')) {
                    $phone_valid = false;
                    break;
                }
            }
            if (!$phone_valid) {
                $error = "Phone number must contain only digits.";
            } else if (empty($email)) {
                $error = "Email is required.";
            } else {
               
                $check_sql = "SELECT * FROM trainers WHERE email='$email'";
                $check_result = mysqli_query($conn, $check_sql);
                
                if (mysqli_num_rows($check_result) > 0) {
                    $error = "Email already exists. Please use a different email.";
                } else {
                    
                    $check_phone_sql = "SELECT * FROM trainers WHERE phone='$phone'";
                    $check_phone_result = mysqli_query($conn, $check_phone_sql);
                    if (mysqli_num_rows($check_phone_result) > 0) {
                        $error = "Phone number already exists. Please use a different phone number.";
                    } else {
                        
                        $fee = 0;
                        if ($specialty == "Strength Training") {
                            $fee = 2000;
                        } else if ($specialty == "Yoga") {
                            $fee = 4000;
                        } else if ($specialty == "CrossFit") {
                            $fee = 5000;
                        } else {
                            $fee = 3000;
                        }
                        
                        $sql = "INSERT INTO trainers (name, specialty, phone, email, fee) VALUES ('$name', '$specialty', '$phone', '$email', $fee)";
                        
                        if (mysqli_query($conn, $sql)) {
                            $message = "Trainer added successfully!";
                            header("Location: list_trainers.php");
                            exit();
                        } else {
                            $error = "Error: " . mysqli_error($conn);
                        }
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Trainer - Gym Management System</title>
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
                    <h2>Add New Trainer</h2>
                    <div class="actions">
                        <a href="list_trainers.php" class="btn btn-secondary">Back to List</a>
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
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="specialty">Trainer Specialization</label>
                        <select id="specialty" name="specialty" required>
                            <option value="">Select Specialization</option>
                            <option value="Strength Training">Strength Training (2000 PKR)</option>
                            <option value="Yoga">Yoga (4000 PKR)</option>
                            <option value="Cardio">Cardio (3000 PKR)</option>
                            <option value="CrossFit">CrossFit (5000 PKR)</option>
                        </select>
                        <small style="display: block; margin-top: 5px; color: #666;">Fee will be set automatically based on specialization</small>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" id="phone" name="phone" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Add Trainer</button>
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

