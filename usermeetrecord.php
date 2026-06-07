<?php
session_start();
require_once('connect.php');
if (!isset($_SESSION['name'])) {
    header('Location: userlogin.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scheduled Meetings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* Navbar Styling */
        .navbar {
            background-color: #03747a;
        }
        .navbar .navbar-brand img {
            width: 60px;
            height: 60px;
        }
        .navbar-brand img {
                width: 50px;
                border-radius: 50%;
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

        /* Container Styling */
        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            margin-top: 30px;
            max-width: 90%;
        }

        /* Table Header Styling */
        .table thead {
            background-color: #03747a;
            color: white;
        }

        /* Footer Styling */
        .footer {
            background-color: #03747a;
            color: white;
            text-align: center;
            padding: 15px;
            position: absolute;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="img/logo main.png" alt="logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="links">
                <a href="booking_dashboard.php" class="btn">Home</a>
                <a href="appointments.php" class="btn">Book Appointment</a>
                <a href="usermeetrecord.php" class="btn">Your Meetings</a>
                <a href="logout.php" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <a href="userprofile.php" class="btn">
                    <img src="img/contacts_2122152.png" alt="User Profile" style="width: 24px; height: 24px;">
                </a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Scheduled Meetings</h2>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Meeting ID</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>From Time</th>
                    <th>To Time</th>
                    <th>Purpose</th>
                    <th>Meeting Mode</th>
                    <th>Status</th>
                    <th>Booked Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM meet_record_tb WHERE user_id = '" . $_SESSION['name'] . "'";
                $res = mysqli_query($link, $query);
                while ($row = mysqli_fetch_array($res)) {
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['meeting_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['user_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['date']); ?></td>
                        <td><?php echo htmlspecialchars($row['from_time']); ?></td>
                        <td><?php echo htmlspecialchars($row['to_time']); ?></td>
                        <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                        <td><?php echo htmlspecialchars($row['meeting_mode']); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                        <td><?php echo htmlspecialchars($row['bookeddate']); ?></td>
                        <td>
                            <a href="delete_meeting.php?meeting_id=<?php echo $row['meeting_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                            <a href="reschedule_meeting.php?meeting_id=<?php echo $row['meeting_id']; ?>" class="btn btn-warning btn-sm">Reschedule</a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
    <footer class="footer mt-5">
        <div>
            <p class="medium">About us</p>
            <p class="small">Scheduling meeting with principal</p>
            <p class="mb-0">&copy; <?php echo date("Y"); ?> Schedule Meet. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
