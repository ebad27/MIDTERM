<?php
session_start();
include '../db.php';

if (!isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $role = $_POST['role'];

  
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
        } else if (empty($email)) {
            $error = "Email is required.";
        } else if (empty($password)) {
            $error = "Password is required.";
        } else if (strlen($password) < 4) {
            $error = "Password must be at least 4 characters.";
        } else {
            
            if (!empty($phone)) {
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
                }
            }
            
            if (empty($error)) {
                
                $check_sql = "SELECT * FROM members WHERE email='$email'";
                $check_result = mysqli_query($conn, $check_sql);
                
                if (mysqli_num_rows($check_result) > 0) {
                    $error = "Email already exists. Please use a different email.";
                } else {
                    
                    if (!empty($phone)) {
                        $check_phone_sql = "SELECT * FROM members WHERE phone='$phone'";
                        $check_phone_result = mysqli_query($conn, $check_phone_sql);
                        if (mysqli_num_rows($check_phone_result) > 0) {
                            $error = "Phone number already exists. Please use a different phone number.";
                        }
                    }
                    
                    if (empty($error)) {
                        $sql = "INSERT INTO members (name, email, password, phone, address, role) VALUES ('$name', '$email', '$password', '$phone', '$address', '$role')";
                        
                        if (mysqli_query($conn, $sql)) {
                            $message = "Member added successfully!";
                            header("Location: list_members.php");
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
    <title>Add Member - Gym Management System</title>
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
                    <h2>Add New Member</h2>
                    <div class="actions">
                        <a href="list_members.php" class="btn btn-secondary">Back to List</a>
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
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" id="phone" name="phone">
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role">
                            <option value="member">Member</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Add Member</button>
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

