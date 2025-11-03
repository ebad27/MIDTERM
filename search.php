<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$search_results = [];
$search_query = "";
$search_type = "trainers";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_query = $_POST['search_query'];
    $search_type = $_POST['search_type'];

    if ($search_type == "trainers") {
        $sql = "SELECT * FROM trainers WHERE name LIKE '%$search_query%' OR specialty LIKE '%$search_query%'";
    } else {
        $sql = "SELECT * FROM memberships WHERE plan_name LIKE '%$search_query%' OR description LIKE '%$search_query%'";
    }

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $search_results[] = $row;
        }
    }
}


$user_name = "User";
if ($_SESSION['role'] != 'admin') {
    $sql = "SELECT name FROM members WHERE email='" . $_SESSION['email'] . "'";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $user_name = $row['name'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - Gym Management System</title>
    <link rel="stylesheet" href="assets/css/fitness-theme.css">
</head>

<body>
    <header>
        <div class="container">
            <h1><a href="welcome.php" style="color: #fff; text-decoration: none;">Gym Management System</a></h1>
            <nav>
                <span>Welcome, <?php echo $user_name; ?>!</span>
                <a href="logout.php" class="btn btn-small btn-logout">Logout</a>
            </nav>
        </div>
    </header>

    <section class="dashboard">
        <div class="container">
            <div class="page-header">
                <h2>Search Trainers & Classes</h2>
                <div class="actions">
                    <a href="welcome.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>

            <div class="content-section">
                <form method="POST" action="" class="search-box">
                    <select name="search_type">
                        <option value="trainers" <?php echo $search_type == "trainers" ? "selected" : ""; ?>>Trainers
                        </option>
                        <option value="classes" <?php echo $search_type == "classes" ? "selected" : ""; ?>>Classes
                        </option>
                    </select>
                    <input type="text" name="search_query" placeholder="Search..." value="<?php echo $search_query; ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>

                <?php if (!empty($search_results)): ?>
                    <div class="data-table">
                        <table>
                            <thead>
                                <?php if ($search_type == "trainers"): ?>
                                    <tr>
                                        <th>Name</th>
                                        <th>Specialty</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Actions</th>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <th>Plan Name</th>
                                        <th>Duration</th>
                                        <th>Price</th>
                                        <th>Description</th>
                                    </tr>
                                <?php endif; ?>
                            </thead>
                            <tbody>
                                <?php foreach ($search_results as $row): ?>
                                    <?php if ($search_type == "trainers"): ?>
                                        <tr>
                                            <td><?php echo $row['name']; ?></td>
                                            <td><?php echo $row['specialty']; ?></td>
                                            <td><?php echo $row['phone']; ?></td>
                                            <td><?php echo $row['email']; ?></td>
                                            <td><a href="bookings/add_booking.php?trainer_id=<?php echo $row['id']; ?>"
                                                    class="btn btn-primary btn-small">Book Trainer</a></td>
                                        </tr>
                                    <?php else: ?>
                                        <tr>
                                            <td><?php echo $row['plan_name']; ?></td>
                                            <td><?php echo $row['duration_months']; ?> months</td>
                                            <td>$<?php echo $row['price']; ?></td>
                                            <td><?php echo $row['description']; ?></td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                    <p>No results found.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Gym Management System. All rights reserved.</p>
        </div>
    </footer>
    <script defer src="assets/js/fitness-theme.js"></script>
</body>

</html>