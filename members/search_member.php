<?php
session_start();
include '../db.php';

if (!isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}

$search_results = [];
$search_query = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_query = $_POST['search_query'];
    $sql = "SELECT * FROM members WHERE name LIKE '%$search_query%' OR email LIKE '%$search_query%'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $search_results[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Members - Gym Management System</title>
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

    <section class="dashboard">
        <div class="container">
            <div class="page-header">
                <h2>Search Members</h2>
                <div class="actions">
                    <a href="list_members.php" class="btn btn-secondary">Back to Members</a>
                </div>
            </div>

            <div class="content-section">
                <form method="POST" action="" class="search-box">
                    <input type="text" name="search_query" placeholder="Search by name or email" value="<?php echo $search_query; ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>

                <?php if (!empty($search_results)): ?>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($search_results as $row): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td><?php echo $row['phone'] ? $row['phone'] : '-'; ?></td>
                                    <td><?php echo $row['address'] ? substr($row['address'], 0, 30) : '-'; ?></td>
                                    <td class="action-links">
                                        <a href="edit_member.php?id=<?php echo $row['id']; ?>" class="edit-link">Edit</a>
                                        <a href="delete_member.php?id=<?php echo $row['id']; ?>" class="delete-link" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                    <p>No members found.</p>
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

