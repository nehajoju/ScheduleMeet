<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-image: url('img/Meeting.jpeg');
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #03747a;
            color: white;
        }

        .navbar-brand img {
            width: 60px;
            height: 60px;
            border-radius: 70%;
        }

        .navbar .nav-link {
            color: #f1eded;          
              font-weight: bold;
        }

        .navbar .nav-link:hover {
            text-decoration: underline;
        }

        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            background: #ffffff;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            border-radius: 16px;
            text-align: center;
            padding: 2rem;
        }
        .custom-outline-btn {
    border-color: rgb(8, 96, 114) !important;
    color: #ffffff !important; /* This ensures the text remains white */
    font-weight: bold;
}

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
            <div class="ms-auto d-flex align-items-center">
                <a href="booking_dashboard.php" class="btn custom-outline-btn mx-2">Home</a>
                <a href="appointments.php" class="btn custom-outline-btn mx-2">Book Appointment</a>
                <a href="meetrecord.php" class="btn custom-outline-btn mx-2">View Scheduled</a>
                <a href="logout.php" class="btn btn-danger mx-2">Logout</a>
            
                
            </div>
        </div>
    </nav>

    <?php
    session_start();
    require_once('connect.php');
    if (isset($_SESSION['name'])) {
        $u_id = $_SESSION['name'];
        $query = "SELECT * FROM `user_tb` WHERE `name` = '$u_id'";
        $res = mysqli_query($link, $query);
        if ($row = mysqli_fetch_assoc($res)) {
    ?>
        <div class="profile-container">
            <h1 id="userName"> <?php echo $row['name']; ?></h1>
            <p id="userPhone"><strong>Phone:</strong> <?php echo $row['phone_no']; ?></p>
            <p id="userEmail"><strong>Email:</strong> <?php echo $row['email']; ?></p>
            <p id="userCategory"><strong>Category:</strong> <?php echo $row['category']; ?></p>
            <button class="btn btn-primary" onclick="window.location.href='useredit.php';">Edit Profile</button>
        </div>
    <?php
        }
    }
    ?>

<footer class="footer mt-5">
        <div>
            <p class="medium">About us</p>
            <p class="small">Scheduling meeting with principal</p>
            <p class="mb-0">&copy; <?php echo date("Y"); ?> Schedule Meet. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
