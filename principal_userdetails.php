<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['username'])) {
    header('Location: principal_login.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal - User Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="./css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
        }

        .navbar {
            background-color: #03747a;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            color: white;
        }

        .nav-links{
            color: #f1eded;
            margin-left: 15px;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar .links a:hover {
            text-decoration: underline;
        }

        .navbar-brand img {
            width: 50px;
            border-radius: 50%;
        }

        .container {
            margin-top: 100px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .table {
            background: white;
        }

        .table thead {
            background: #343a40;
            color: white;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .btn-danger:hover {
            background: #c82333;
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
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="principaldashboard.php">
                <img src="img/logo main.png" alt="logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-white" href="principaldashboard.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="principalmeeting_management.php">Appointments</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="principal_schedule_meeting.php">Schedule Meeting</a></li>
                    <li class="nav-item">
                        <a href="logoutprincipal.php" class="btn btn-danger btn-sm">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- User Details Table -->
    <div class="container">
        <h2>User Details</h2>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>SI NO</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Category</th>

                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM user_tb";
                $res = mysqli_query($link, $query);
                $count = 1;

                while ($row = mysqli_fetch_array($res)) { ?>
                    <tr>
                        <td><?= $count++; ?></td>
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['phone_no']); ?></td>
                        <td><?= htmlspecialchars($row['category']); ?></td>

                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; <?= date("Y"); ?> Schedule Meet. All Rights Reserved.</p>
    </footer>

</body>

</html>