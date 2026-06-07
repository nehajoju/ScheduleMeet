<?php
session_start();
require_once('connect.php');
if (isset($_SESSION['username'])) {
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Meeting Management</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="./css/style.css">
        <style>
            body {

                font-family: Arial, sans-serif;
                color: #333;
                margin: 0;
                padding: 0;
            }

            .navbar {
                background-color: #03747a;
            }

            .navbar-brand img {
                width: 60px;
                border-radius: 60%;
            }

            .navbar-nav .nav-link {
                color: #fff !important;
                font-weight: bold;
                transition: 0.3s;
            }

            .navbar-nav .nav-link:hover {
                color: #f8d210 !important;
            }

            .container {
                background: rgba(255, 255, 255, 0.9);
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
                margin-top: 20px;
            }

            h2 {
                text-align: center;
                font-weight: bold;
                color: #333;
                margin-bottom: 20px;
            }

            table {
                background: #fff;
                border-radius: 10px;
                overflow: hidden;
            }

            table thead {
                background: #343a40;
                color: #fff;
            }

            table tbody tr:hover {
                background: #f1f1f1;
            }

            .btn-danger:hover {
                background: #c82333;
            }

            .btn-warning:hover {
                background: #e0a800;
            }

            .footer {
                background: #03747a;
                color: white;
                text-align: center;
                padding: 15px;
                position: fixed;
                bottom: 0;
                width: 100%;
                font-size: 14px;
                font-weight: 500;
            }
        </style>
    </head>

    <body>
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <img src="img/logo main.png" class="br-logo" alt="logo">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="admindashboard.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin_schedule_meeting.php">View Scheduled</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin_userdetails.php">User Details</a></li>
                        <li class="nav-item">
                            <a href="logoutadmin.php" class="btn btn-danger btn-sm">Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container mt-4">
            <h2>Meeting Management</h2>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Meeting ID</th>
                        <th>User nam</th>
                        <th>Date</th>
                        <th>From Time</th>
                        <th>To Time</th>
                        <th>Booked Date</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM meet_record_tb ORDER BY bookeddate DESC";
                    $res = mysqli_query($link, $query);
                    while ($row = mysqli_fetch_array($res)) {
                    ?>
                        <tr>
                            <td><?= $row['meeting_id']; ?></td>
                            <td><?= $row['user_id']; ?></td>
                            <td><?= $row['date']; ?></td>
                            <td><?= $row['from_time']; ?></td>
                            <td><?= $row['to_time']; ?></td>
                            <td><?= $row['bookeddate']; ?></td>
                            <td><?= $row['purpose']; ?></td>
                            <td><?= $row['status']; ?></td>
                            <td>
                                <a href="approve_meeting.php?meeting_id=<?= $row['meeting_id']; ?>" class="btn btn-success btn-sm">Approve</a>
                                <a href="reject_meeting.php?meeting_id=<?= $row['meeting_id']; ?>" class="btn btn-danger btn-sm">Reject</a>
                                <a href="cancel_meeting.php?meeting_id=<?= $row['meeting_id']; ?>" class="btn btn-warning btn-sm">Cancel</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <footer class="footer mt-5">
            <p class="mb-0">&copy; <?php echo date("Y"); ?> Schedule Meet. All Rights Reserved.</p>
        </footer>
    </body>

    </html>

<?php
} else {
    header('Location: adminlogin.html');
    exit();
}
?>