<?php
session_start();
require_once('connect.php');
if (isset($_SESSION['username'])) {

        // Fetch unread notifications for the principal
        $notif_query = "SELECT COUNT(*) AS unread_count FROM re_notifications WHERE status = 'Unread'";
        $notif_result = mysqli_query($link, $notif_query);
        $notif_row = mysqli_fetch_assoc($notif_result);
        $unread_count = $notif_row['unread_count'];
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Principal Dashboard</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

        <style>
            /* Navbar Styling */
            .navbar {
                background-color: #03747a;
            }

            .navbar-brand img {
                width: 50px;
                border-radius: 50%;
            }

            .navbar .navbar-brand img {
                width: 60px;
                height: 60px;
            }

            .navbar .links a {
                color: #f1eded;
                margin-left: 15px;
                font-weight: bold;
                text-decoration: none;
            }

            .navbar .links a:hover {
                text-decoration: underline;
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
                border: 2px solidrgb(5, 5, 5);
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
        </style>

    </head>

    <body style="background-image: url('img/Meeting.jpeg'); background-size: cover; background-repeat: no-repeat; background-position: center;">

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <img src="img/logo main.png" alt="logo">
                </a> <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="links">
                    <a href="principalmeeting_management.php" class="btn">Manage Meetings</a>
                    <a href="principal_schedule_meeting.php" class="btn">View Scheduled</a>
                    <a href="principal_userdetails.php" class="btn">User Details</a>
                    <a href="principal_notifications.php" class="btn notif-icon">
                <img src="img/bell.png" alt="Notifications" style="width: 24px; height: 24px;">
                <?php if ($unread_count > 0) { ?>
                    <span class="notification-badge bg-danger"><?php echo $unread_count; ?></span>
                <?php } ?>
            </a>
                    <a href="logoutprincipal.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                    
                    
                </div>
            </div>
        </nav>

        <!-- Main Content Section -->
        <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
            <div class="row justify-content-center g-3">
                <!-- Secondary Card - Manage Meetings -->
                <div class="col-md-4 col-sm-12 d-flex justify-content-center">
                    <div class="card card-custom secondary-card shadow-sm text-center">
                        <img src="img/b6.jpg" class="card-img-top" alt="Manage Meetings">
                        <div class="card-body">
                            <h6 class="card-title">Manage Meetings</h6>
                            <p class="card-text text-muted small">Approve, reject, or schedule meetings.</p>
                            <a href="principalmeeting_management.php" class="btn w-100 custom-btn">Manage</a>
                        </div>
                    </div>
                </div>

                <!-- Main Card - View Scheduled Meetings -->
                <div class="col-md-4 col-sm-12 d-flex justify-content-center">
                    <div class="card card-custom main-card shadow-lg text-center">
                        <img src="img/b2.jpg" class="card-img-top" alt="View Scheduled">
                        <div class="card-body">
                            <h5 class="card-title ">Scheduled Meetings</h5>
                            <p class="card-text text-muted small">View all upcoming and past meetings.</p>
                            <a href="principal_schedule_meeting.php" class="btn w-100 custom-btn">View Schedule</a>
                        </div>
                    </div>
                </div>

                <!-- Secondary Card - View User Details -->
                <div class="col-md-4 col-sm-12 d-flex justify-content-center">
                    <div class="card card-custom secondary-card shadow-sm text-center">
                        <img src="img/admin.jpg" class="card-img-top" alt="User Details">
                        <div class="card-body">
                            <h6 class="card-title">User Details</h6>
                            <p class="card-text text-muted small">View all registered users details.</p>
                            <a href="principal_userdetails.php" class="btn w-100 custom-btn">View Users</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footer -->
        <footer class="footer mt-5">
        <p class="mb-0">&copy; <?= date("Y"); ?> Schedule Meet. All Rights Reserved.</p>
    </footer>

    </body>

    </html>
<?php
} else {
    header('Location: principal_login.html');
}
?>