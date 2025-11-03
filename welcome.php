<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$user_role = $_SESSION['role'];
$user_email = $_SESSION['email'];


$user_name = "User";
if ($user_role == 'admin') {
    $user_name = "Admin";
} else {
    $sql = "SELECT name FROM members WHERE email='$user_email'";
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
    <title>Welcome - Gym Management System</title>
    <link rel="stylesheet" href="assets/css/fitness-theme.css">
</head>

<body>
    <header>
        <div class="container">
            <div class="ft-flex-center">
                <div class="ft-logo-svg">
                    <svg viewBox="0 0 140 140" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <!-- Glow filter -->
                            <filter id="glow" x="-50%" y="-50%" width="200%" height="200%">
                                <feGaussianBlur stdDeviation="4" result="blur" />
                                <feMerge>
                                    <feMergeNode in="blur" />
                                    <feMergeNode in="SourceGraphic" />
                                </feMerge>
                            </filter>

                            <!-- Blue gradient -->
                            <linearGradient id="blueGradient" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#4f46e5" />
                                <stop offset="100%" stop-color="#06b6d4" />
                            </linearGradient>

                            <!-- Orange-pink gradient -->
                            <linearGradient id="orangePinkGradient" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#ff7a59" />
                                <stop offset="50%" stop-color="#ff4d6d" />
                                <stop offset="100%" stop-color="#7c3aed" />
                            </linearGradient>

                            <!-- Soft shine overlay -->
                            <linearGradient id="shine" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="rgba(255,255,255,0.25)" />
                                <stop offset="100%" stop-color="rgba(255,255,255,0.05)" />
                            </linearGradient>
                        </defs>

                        <g filter="url(#glow)">
                            <!-- Barbell handle -->
                            <rect x="35" y="63" width="70" height="14" rx="4" fill="url(#blueGradient)" />

                            <!-- Left plates -->
                            <rect x="22" y="56" width="6" height="28" rx="2" fill="url(#orangePinkGradient)" />
                            <rect x="28" y="59" width="5" height="22" rx="2" fill="url(#orangePinkGradient)" />

                            <!-- Right plates -->
                            <rect x="112" y="56" width="6" height="28" rx="2" fill="url(#orangePinkGradient)" />
                            <rect x="107" y="59" width="5" height="22" rx="2" fill="url(#orangePinkGradient)" />

                            <!-- Flame symbol above the bar -->
                            <path d="M70 40 C74 50,64 55,70 65 C76 58,84 60,82 47 C80 35,70 32,70 40Z"
                                fill="url(#orangePinkGradient)" />

                            <!-- Shine overlay -->
                            <rect x="35" y="63" width="70" height="14" rx="4" fill="url(#shine)" />
                        </g>
                    </svg>


                </div>
                <h1>Gym Management System</h1>
            </div>
            <nav>
                <span>Welcome, <?php echo $user_name; ?>!</span>
                <a href="logout.php" class="btn btn-small btn-logout">Logout</a>
            </nav>
        </div>
    </header>

    <?php if ($user_role == 'member'): ?>

        <section class="member-hero">
            <div class="container">
                <div
                    style="background: linear-gradient(135deg, var(--purple-primary) 0%, var(--purple-dark) 50%, var(--coral-pink) 100%); padding: 4rem 2rem; border-radius: 20px; color: white; text-align: center; box-shadow: 0 10px 40px rgba(159, 95, 145, 0.3); animation: heroPulse 4s ease-in-out infinite;">
                    <h2 style="font-size: 3rem; margin-bottom: 1rem; font-weight: 700;">Transform Your Fitness Journey</h2>
                    <p style="font-size: 1.3rem; margin-bottom: 2rem; opacity: 0.95;">Book trainers, explore classes, and
                        achieve your goals</p>
                    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                        <div
                            style="background: rgba(255,255,255,0.2); padding: 1.5rem; border-radius: 15px; backdrop-filter: blur(10px); min-width: 200px;">
                            <div style="font-size: 3rem; margin-bottom: 0.5rem;">💪</div>
                            <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Personal Training</h3>
                            <p style="opacity: 0.9;">Work with expert trainers</p>
                        </div>
                        <div
                            style="background: rgba(255,255,255,0.2); padding: 1.5rem; border-radius: 15px; backdrop-filter: blur(10px); min-width: 200px;">
                            <div style="font-size: 3rem; margin-bottom: 0.5rem;">🏋️</div>
                            <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Group Classes</h3>
                            <p style="opacity: 0.9;">Join fitness classes</p>
                        </div>
                        <div
                            style="background: rgba(255,255,255,0.2); padding: 1.5rem; border-radius: 15px; backdrop-filter: blur(10px); min-width: 200px;">
                            <div style="font-size: 3rem; margin-bottom: 0.5rem;">📊</div>
                            <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Track Progress</h3>
                            <p style="opacity: 0.9;">Monitor your results</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="dashboard">
        <div class="container">
            <h2>Dashboard</h2>

            <?php if ($user_role == 'admin'): ?>
                <div class="dashboard-grid">
                    <div class="dashboard-card">
                        <h3>🔍 Search</h3>
                        <p>Search across all records</p>
                        <a href="admin_search.php" class="btn btn-accent">Admin Search</a>
                    </div>

                    <div class="dashboard-card">
                        <h3>Members</h3>
                        <p>Manage gym members</p>
                        <a href="members/list_members.php" class="btn btn-accent">View Members</a>
                        <a href="members/add_member.php" class="btn btn-outline">Add Member</a>
                    </div>

                    <div class="dashboard-card">
                        <h3>Trainers</h3>
                        <p>Manage trainers</p>
                        <a href="trainers/list_trainers.php" class="btn btn-accent">View Trainers</a>
                        <a href="trainers/add_trainer.php" class="btn btn-outline">Add Trainer</a>
                    </div>

                    <div class="dashboard-card">
                        <h3>Memberships</h3>
                        <p>Manage membership plans</p>
                        <a href="memberships/list_plans.php" class="btn btn-accent">View Plans</a>
                        <a href="memberships/add_plan.php" class="btn btn-outline">Add Plan</a>
                    </div>

                    <div class="dashboard-card">
                        <h3>Bookings</h3>
                        <p>Manage bookings</p>
                        <a href="bookings/list_bookings.php" class="btn btn-accent">View Bookings</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="dashboard-grid">
                    <div class="dashboard-card">
                        <h3>👤 My Profile</h3>
                        <p>Update your personal information</p>
                        <a href="members/edit_profile.php" class="btn btn-accent">Edit My Profile</a>
                    </div>

                    <div class="dashboard-card">
                        <h3>🔍 Search & Book</h3>
                        <p>Find trainers and classes</p>
                        <a href="search.php" class="btn btn-accent">Search Trainers & Classes</a>
                        <a href="bookings/add_booking.php" class="btn btn-outline">Make a Booking</a>
                    </div>

                    <div class="dashboard-card">
                        <h3>Trainers</h3>
                        <p>View available trainers</p>
                        <a href="trainers/list_trainers.php" class="btn btn-accent">View Trainers</a>
                    </div>

                    <div class="dashboard-card">
                        <h3>Memberships</h3>
                        <p>View membership plans</p>
                        <a href="memberships/list_plans.php" class="btn btn-accent">View Plans</a>
                    </div>

                    <div class="dashboard-card">
                        <h3>My Bookings</h3>
                        <p>View your bookings</p>
                        <a href="bookings/list_bookings.php" class="btn btn-accent">View Bookings</a>
                    </div>
                </div>
            <?php endif; ?>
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