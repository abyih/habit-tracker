<?php
include 'head.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3 mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php">
            <span class="bg-white text-dark p-2 rounded-3 me-2">HT</span>
            Habit Tracker
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo ($current_page == 'dashboard.php') ? 'active fw-bold text-white' : ''; ?>"
                        href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo ($current_page == 'habits.php' || $current_page == 'edithabit.php') ? 'active fw-bold text-white' : ''; ?>"
                        href="habits.php">My Habits</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo ($current_page == 'friends.php') ? 'active fw-bold text-white' : ''; ?>"
                        href="friends.php">Friends</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo ($current_page == 'requests.php') ? 'active fw-bold text-white' : ''; ?>"
                        href="requests.php">Requests</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo ($current_page == 'partnerdashboard.php' || $current_page == 'partnerDashboard.php') ? 'active fw-bold text-white' : ''; ?>"
                        href="partnerDashboard.php">Accountability</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo ($current_page == 'leaderboard.php') ? 'active fw-bold text-white' : ''; ?>"
                        href="leaderboard.php">Leaderboard</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-primary rounded-pill px-4 shadow-sm" href="../controllers/logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container">