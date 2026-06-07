<?php
session_start();
require_once('connect.php');

// Redirect to login page if user is not logged in
if (!isset($_SESSION['name'])) {
    header('Location: userlogin.html');
    exit();
}

// Use 'user_name' from session if that's what your DB stores
$user_name = $_SESSION['name'];

// Fetch unread notifications count securely
$count_query = "SELECT COUNT(*) AS unread_count FROM notifications WHERE user_id = ? AND status = 'unread'";
$stmt = mysqli_prepare($link, $count_query);
mysqli_stmt_bind_param($stmt, "s", $user_name);
mysqli_stmt_execute($stmt);
$count_result = mysqli_stmt_get_result($stmt);
$count_row = mysqli_fetch_assoc($count_result);
$unread_count = $count_row['unread_count'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            height: 100vh;
            display: flex;
            flex-direction: column;
            background-image: url('img/Meeting.jpeg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            margin: 0;
            padding: 0;
        }

        /* Navbar */
        .navbar {
            background-color: #03747a;
        }

        .navbar-brand img {
            width: 60px;
            height: 60px;
            border-radius: 70%;
        }

        .navbar-nav {
            margin-left: auto;
        }

        .navbar .nav-link {
            color: rgb(237, 240, 241) !important;
            font-weight: bold;
        }

        .navbar .nav-link:hover {
            text-decoration: underline;
        }

        /* Notification Badge */
        .notification-icon {
            position: relative;
            display: inline-block;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: white;
            font-size: 12px;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            text-align: center;
            line-height: 18px;
            font-weight: bold;
        }

        /* Footer */
        .footer {
            background-color: #03747a;
            color: white;
            text-align: center;
            padding: 15px;
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        /* Card Styling */
        .card-custom {
            border-radius: 12px;
            overflow: hidden;
        }

        .card-custom img {
            height: 120px;
            object-fit: cover;
        }

        .main-card {
            width: 18rem;
        }

        .secondary-card {
            width: 14rem;
            opacity: 0.9;
        }

        .custom-btn {
            background-color: #03747a;
            border-color: #03747a;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }

        .custom-btn:hover {
            background-color: #025c60;
            border-color: #025c60;
        }

        .custom-outline-btn {
            border-color: rgb(8, 96, 114) !important;
            color: rgb(244, 245, 246) !important;
            font-weight: bold;
        }

        .custom-outline-btn:hover {
            background-color: #025c60;
            color: rgb(8, 8, 8) !important;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="img/logo main.png" alt="logo">
            </a>
            <div class="ms-auto d-flex align-items-center">
                
                <a href="appointments.php" class="btn custom-outline-btn mx-2">Book Appointment</a>
                <a href="meetrecord.php" class="btn custom-outline-btn mx-2">View Scheduled</a>
                <a href="notifications.php" class="btn notification-icon">
                    <img src="img/bell.png" alt="Notifications" style="width: 24px; height: 24px;">
                    <?php if ($unread_count > 0) { ?>
                        <span class="notification-badge"><?= $unread_count ?></span>
                    <?php } ?>
                </a>
                <a href="logout.php" class="btn btn-danger mx-2">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                
                <a href="userprofile.php" class="btn mx-2">
                    <img src="img/contacts_2122152.png" alt="User Profile" style="width: 24px; height: 24px;">
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="row justify-content-center g-3">

            <!-- View Scheduled Meetings -->
            <div class="col-md-4 col-sm-12 d-flex justify-content-center">
                <div class="card card-custom secondary-card shadow-sm text-center">
                    <img src="img/b5.jpg" class="card-img-top" alt="View Scheduled">
                    <div class="card-body">
                        <h6 class="card-title">All Scheduled Meetings</h6>
                        <p class="card-text text-muted small">Check all upcoming meetings.</p>
                        <a href="meetrecord.php" class="btn w-100 custom-btn">View All</a>
                    </div>
                </div>
            </div>

            <!-- Book Appointment -->
            <div class="col-md-4 col-sm-12 d-flex justify-content-center">
                <div class="card card-custom main-card shadow-lg text-center">
                    <img src="img/b4.jpg" class="card-img-top" alt="Book Appointment">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Book Appointment</h5>
                        <p class="card-text text-muted small">Schedule your meetings here.</p>
                        <a href="appointments.php" class="btn w-100 custom-btn">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Your Scheduled Meetings -->
            <div class="col-md-4 col-sm-12 d-flex justify-content-center">
                <div class="card card-custom secondary-card shadow-sm text-center">
                    <img src="img/b2.jpg" class="card-img-top" alt="Your Meetings">
                    <div class="card-body">
                        <h6 class="card-title">Your Scheduled Meetings</h6>
                        <p class="card-text text-muted small">Check your meetings.</p>
                        <a href="usermeetrecord.php" class="btn w-100 custom-btn">View Yours</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-5 text-center">
        <p class="medium">About us</p>
        <p class="small">Scheduling meeting with principal</p>
        <p class="mb-0">&copy; <?php echo date("Y"); ?> Schedule Meet. All Rights Reserved.</p>
    </footer>

</body>
</html>
