<?php
session_start();

if (isset($_SESSION['email'])) {
    header("Location: welcome.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Management System</title>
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
        </div>
    </header>

    <section class="ft-hero">
        <div class="ft-hero-wrapper">
            <div class="ft-hero-content">
                <div class="ft-hero-text">
                    <h1 class="ft-hero-headline">TRAIN.<br>SWEAT.<br>CONQUER🔥</h1>
                </div>
                <div class="ft-hero-glass-card">
                    <h2>IGNITE YOUR DRIVE</h2>
                    <div class="hero-buttons">
                        <a href="login.php" class="btn btn-hero-login">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M18 8H17V6C17 3.24 14.76 1 12 1S7 3.24 7 6V8H6C4.9 8 4 8.9 4 10V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V10C20 8.9 19.1 8 18 8ZM12 3C13.66 3 15 4.34 15 6V8H9V6C9 4.34 10.34 3 12 3ZM18 20H6V10H18V20Z"
                                    fill="currentColor" />
                                <path
                                    d="M12 17C13.1 17 14 16.1 14 15C14 13.9 13.1 13 12 13C10.9 13 10 13.9 10 15C10 16.1 10.9 17 12 17Z"
                                    fill="currentColor" />
                            </svg>
                            LOG IN
                        </a>
                        <a href="signup.php" class="btn btn-hero-signup">
                            SIGN UP
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM15 8C16.1 8 17 8.9 17 10V14C17 15.1 16.1 16 15 16H9C7.9 16 7 15.1 7 14V10C7 8.9 7.9 8 9 8H15ZM12 19C13.66 19 15 17.66 15 16C15 14.34 13.66 13 12 13C10.34 13 9 14.34 9 16C9 17.66 10.34 19 12 19Z"
                                    fill="currentColor" />
                                <circle cx="9" cy="10" r="1" fill="currentColor" />
                                <circle cx="15" cy="10" r="1" fill="currentColor" />
                                <path d="M10 12H14V14H10V12Z" fill="currentColor" />
                                <path d="M8 18L12 22L16 18H14L12 20L10 18H8Z" fill="currentColor" />
                            </svg>
                        </a>
                    </div>
                </div>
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