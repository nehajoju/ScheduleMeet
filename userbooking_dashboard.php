<?php
session_start();
require_once('connect.php');
if (isset($_SESSION['name'])) {

?>


<!-- html code -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="./css/style.css">
  <style>
    .navbar {
            background-color: #03747a;
        }

        .navbar .navbar-brand img {
            width: 50px;
            height: 50px;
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
  </style>

</head>

<body style="background-image: url('img/Meeting.jpeg'); background-size: cover; background-repeat: no-repeat; background-position: center;">
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"><img src="img/3886130.jpg" class="br-logo" alt="logo"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="links">
        <a href="appointments.php" class="btn">Book Appointment</a>
        <a href="meetrecord.php" class="btn">View Scheduled</a>
        <a href="logout.php" class="btn">Logout</a>
        <a href="userprofile.php" class="btn">
          <img src="img/contacts_2122152.png" alt="User Profile" style="width: 24px; height: 24px;">
      </a>
      </div>
    </div>
  </nav>

  <div class="links d-flex justify-content-center gap-3 mt-4">
    <!-- Book Appointment Card -->
    <div class="card" style="width: 18rem;">
      <img src="img/card1.png" class="card-img-top" alt="Book Appointment">
      <div class="card-body text-center">
        <h5 class="card-title">Book Appointment</h5>
        <p class="card-text">Schedule your meeting with the principal.</p>
        <a href="appointments.php" class="btn btn-primary">Book Now</a>
      </div>
    </div>

    <!-- View Scheduled Meeting Card -->
    <div class="card" style="width: 18rem;">
      <img src="img/card2.png" class="card-img-top" alt="View Scheduled">
      <div class="card-body text-center">
        <h5 class="card-title">View Scheduled Meetings</h5>
        <p class="card-text">Check all your upcoming and past meetings.</p>
        <a href="meetrecord.php" class="btn btn-primary">View Meetings</a>
      </div>
    </div>
  </div>

</body>

</html>
<?php
}
 else {
  
  header('Location: userlogin.html');

}
?>
