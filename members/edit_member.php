<?php session_start();
include '../db.php';
if (!isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}
$message = "";
$member_data = null;
$id = $_GET['id'];
$sql = "SELECT * FROM members WHERE id=$id";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) == 1) {
    $member_data = mysqli_fetch_assoc($result);
} else {
    $message = "Member not found.";
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $role = $_POST['role'];
    if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
        $message = "Name should only contain letters and spaces.";
    } elseif (!is_numeric($phone)) {
        $message = "Phone number should contain only numbers.";
    } else {
        $check_email = "SELECT * FROM members WHERE email='$email' AND id!=$id";
        $email_result = mysqli_query($conn, $check_email);
        if (mysqli_num_rows($email_result) > 0) {
            $message = "Email already exists.";
        } else {
            $check_phone = "SELECT * FROM members WHERE phone='$phone' AND id!=$id";
            $phone_result = mysqli_query($conn, $check_phone);
            if (mysqli_num_rows($phone_result) > 0) {
                $message = "Phone number already exists.";
            } else {
                $sql = "UPDATE members SET name='$name', email='$email', password='$password', phone='$phone', address='$address', role='$role' WHERE id=$id";
                if (mysqli_query($conn, $sql)) {
                    $message = "Member updated successfully!";
                    header("Location: list_members.php");
                    exit();
                } else {
                    $message = "Error: " . mysqli_error($conn);
                }
            }
        }
    }
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member - Gym Management System</title>
    <link rel="stylesheet" href="../assets/css/fitness-theme.css">
</head>

<body>
    <header>
        <div class="container">
            <h1><a href="../welcome.php" style="color: #fff; text-decoration: none;">Gym Management System</a></h1>
            <nav> <span>Welcome, <?php echo $_SESSION['email']; ?></span> <a href="../logout.php"
                    class="btn btn-small">Logout</a> </nav>
        </div>
    </header>
    <section class="signup-section">
        <div class="container">
            <div class="content-section">
                <div class="page-header">
                    <h2>Edit Member</h2>
                    <div class="actions">
                        <a href="list_members.php" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <?php if ($member_data): ?>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" value="<?php echo $member_data['name']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo $member_data['email']; ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="text" id="password" name="password" value="<?php echo $member_data['password']; ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" value="<?php echo $member_data['phone']; ?>">
                        </div>

                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea id="address" name="address"><?php echo $member_data['address']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="role">Role</label>
                            <select id="role" name="role">
                                <option value="member" <?php echo $member_data['role'] == 'member' ? 'selected' : ''; ?>>
                                    Member
                                </option>
                                <option value="admin" <?php echo $member_data['role'] == 'admin' ? 'selected' : ''; ?>>Admin
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Member</button>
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