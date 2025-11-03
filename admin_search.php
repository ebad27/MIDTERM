<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$search_results = [];
$search_query = "";
$search_type = "all";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_query = $_POST['search_query'];
    $search_type = $_POST['search_type'];

    if ($search_type == "all" || $search_type == "members") {
        $sql_members = "SELECT * FROM members WHERE name LIKE '%$search_query%' OR email LIKE '%$search_query%' OR phone LIKE '%$search_query%'";
        $result_members = mysqli_query($conn, $sql_members);

        if ($result_members && mysqli_num_rows($result_members) > 0) {
            while ($row = mysqli_fetch_assoc($result_members)) {
                $row['type'] = 'member';
                $search_results[] = $row;
            }
        }
    }

    if ($search_type == "all" || $search_type == "trainers") {
        $sql_trainers = "SELECT * FROM trainers WHERE name LIKE '%$search_query%' OR specialty LIKE '%$search_query%' OR email LIKE '%$search_query%'";
        $result_trainers = mysqli_query($conn, $sql_trainers);

        if ($result_trainers && mysqli_num_rows($result_trainers) > 0) {
            while ($row = mysqli_fetch_assoc($result_trainers)) {
                $row['type'] = 'trainer';
                $search_results[] = $row;
            }
        }
    }

    if ($search_type == "all" || $search_type == "memberships") {
        $sql_plans = "SELECT * FROM memberships WHERE plan_name LIKE '%$search_query%' OR description LIKE '%$search_query%'";
        $result_plans = mysqli_query($conn, $sql_plans);

        if ($result_plans && mysqli_num_rows($result_plans) > 0) {
            while ($row = mysqli_fetch_assoc($result_plans)) {
                $row['type'] = 'membership';
                $search_results[] = $row;
            }
        }
    }
}


$user_name = "Admin";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Search - Gym Management System</title>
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
                <h2>Admin Search</h2>
                <div class="actions">
                    <a href="welcome.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>

            <div class="content-section">
                <form method="POST" action="" class="search-box">
                    <select name="search_type">
                        <option value="all" <?php echo $search_type == "all" ? "selected" : ""; ?>>All Records</option>
                        <option value="members" <?php echo $search_type == "members" ? "selected" : ""; ?>>Members Only
                        </option>
                        <option value="trainers" <?php echo $search_type == "trainers" ? "selected" : ""; ?>>Trainers Only
                        </option>
                        <option value="memberships" <?php echo $search_type == "memberships" ? "selected" : ""; ?>>
                            Memberships Only</option>
                    </select>
                    <input type="text" name="search_query" placeholder="Search..." value="<?php echo $search_query; ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>

                <?php if (!empty($search_results)): ?>
                    <div class="data-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Details</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($search_results as $row): ?>
                                    <tr>
                                        <td><strong><?php echo ucfirst($row['type']); ?></strong></td>
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td>
                                            <?php if ($row['type'] == 'member'): ?>
                                                Phone: <?php echo $row['phone'] ? $row['phone'] : '-'; ?>
                                            <?php elseif ($row['type'] == 'trainer'): ?>
                                                Specialty: <?php echo $row['specialty']; ?>
                                            <?php else: ?>
                                                Duration: <?php echo $row['duration_months']; ?> months
                                            <?php endif; ?>
                                        </td>
                                        <td class="action-links">
                                            <?php if ($row['type'] == 'member'): ?>
                                                <a href="members/edit_member.php?id=<?php echo $row['id']; ?>"
                                                    class="edit-link">Edit</a>
                                                <a href="members/delete_member.php?id=<?php echo $row['id']; ?>" class="delete-link"
                                                    onclick="return confirm('Are you sure?')">Delete</a>
                                            <?php elseif ($row['type'] == 'trainer'): ?>
                                                <a href="trainers/edit_trainer.php?id=<?php echo $row['id']; ?>"
                                                    class="edit-link">Edit</a>
                                                <a href="trainers/delete_trainer.php?id=<?php echo $row['id']; ?>"
                                                    class="delete-link" onclick="return confirm('Are you sure?')">Delete</a>
                                            <?php else: ?>
                                                <a href="memberships/edit_plan.php?id=<?php echo $row['id']; ?>"
                                                    class="edit-link">Edit</a>
                                                <a href="memberships/delete_plan.php?id=<?php echo $row['id']; ?>"
                                                    class="delete-link" onclick="return confirm('Are you sure?')">Delete</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                    <p class="ft-text-center" style="color: var(--text-muted); font-size: 1.1rem;">No results found.</p>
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