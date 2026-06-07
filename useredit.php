<?php
session_start();
require_once('connect.php');

// Check if the user is logged in
if (!isset($_SESSION['name'])) {
    header('Location: userlogin.html');
    exit();
}

$u_id = $_SESSION['name'];

// Fetch user data
$query = "SELECT * FROM user_tb WHERE name = '$u_id'";
$result = mysqli_query($link, $query);
$row = mysqli_fetch_assoc($result);

// Update profile if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_name = mysqli_real_escape_string($link, $_POST['name']);
    $new_phone = mysqli_real_escape_string($link, $_POST['phone']);
    $new_email = mysqli_real_escape_string($link, $_POST['email']);
    $new_category = mysqli_real_escape_string($link, $_POST['category']);
    
    // Perform update
    $update_query = "UPDATE user_tb SET name = '$new_name', phone_no = '$new_phone', email = '$new_email', category = '$new_category' WHERE name = '$u_id'";
    
    if (mysqli_query($link, $update_query)) {
        $_SESSION['name'] = $new_name; // Update session if name changes
        echo "<script>alert('Profile updated successfully'); window.location.href='userprofile.php';</script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
    background-image: url('img/Meeting.jpeg');
    background-size: cover;
    background-position: center;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.edit-box {
    width: 350px;
    padding: 20px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    text-align: center;
}


h3 {
    font-size: 20px;
    text-align: center;
    margin-bottom: 15px;
    color: #03747a;
}

input, select {
    width: 100%;
    padding: 8px;
    margin: 5px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    outline: none;
}

input:focus, select:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

.error {
    color: red;
    font-size: 12px;
    display: none;
    text-align: left;
}

.btn {
    width: 100%;
    margin-top: 10px;
    font-size: 14px;
}

input[type="submit"] {
    background-color: #007bff;
    color: white;
    font-weight: bold;
    border: none;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #0056b3;
}

    </style>
</head>
<body>
<section>
    <div class="edit-box">
        <h3>Edit Profile</h3>
        <form id="editForm" method="POST">

            <div class="mb-2">
                <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" 
                    value="<?php echo htmlspecialchars($row['name']); ?>" required>
                <span class="error" id="nameError">Name must be at least 3 letters</span>
            </div>

            <div class="mb-2">
                <input type="text" class="form-control" name="phone" id="phone" placeholder="Enter Phone Number" 
                    value="<?php echo htmlspecialchars($row['phone_no']); ?>" required>
                <span class="error" id="phoneError">Must be a 10-digit number</span>
            </div>

            <div class="mb-2">
                <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email" 
                    value="<?php echo htmlspecialchars($row['email']); ?>" required>
                <span class="error" id="emailError">Invalid email format</span>
            </div>

            <div class="mb-2">
                <select class="form-select" id="category" name="category" required>
                    <option value="" disabled>Select a category</option>
                    <option value="Staff" <?php if ($row['category'] == 'Staff') echo 'selected'; ?>>Staff</option>
                    <option value="Student" <?php if ($row['category'] == 'Student') echo 'selected'; ?>>Student</option>
                    <option value="Parent" <?php if ($row['category'] == 'Parent') echo 'selected'; ?>>Parent</option>
                    <option value="Guest" <?php if ($row['category'] == 'Guest') echo 'selected'; ?>>Guest</option>
                    <option value="Alumnae" <?php if ($row['category'] == 'Alumnae') echo 'selected'; ?>>Alumnae</option>
                </select>
                <span class="error" id="categoryError">Please select a category</span>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>

        </form>
    </div>
</section>

    <script>
        $(document).ready(function () {
            $("#editForm").on("submit", function (event) {
                let isValid = true;
                let name = $("#name").val().trim();
                let phone = $("#phone").val().trim();
                let email = $("#email").val().trim();
                let category = $("#category").val();

                $(".error").hide();

                if (!/^[a-zA-Z]{3,}$/.test(name)) {
                    $("#nameError").show();
                    isValid = false;
                }
                if (!/^\d{10}$/.test(phone)) {
                    $("#phoneError").show();
                    isValid = false;
                }
                if (!/^\S+@\S+\.\S+$/.test(email)) {
                    $("#emailError").show();
                    isValid = false;
                }
                if (!category) {
                    $("#categoryError").show();
                    isValid = false;
                }

                if (!isValid) {
                    event.preventDefault();
                    alert("Please correct the errors before submitting.");
                }
            });
        });
    </script>
</body>
</html>
