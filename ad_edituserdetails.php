<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['username'])) {
    header('Location: adminlogin.html');
    exit();
}

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    $query = "SELECT * FROM user_tb WHERE user_id = '$user_id'";
    $result = mysqli_query($link, $query);
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        echo "User not found.";
        exit();
    }
}

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $phone_no = $_POST['phone_no'];
    $category = $_POST['category'];
    $email = $_POST['email'];

    $updateQuery = "UPDATE user_tb SET name='$name', phone_no='$phone_no', category='$category', email='$email' WHERE user_id='$user_id'";

    if (mysqli_query($link, $updateQuery)) {
        echo "<script>alert('User updated successfully!'); window.location.href='admin_userdetails.php';</script>";
    } else {
        echo "Error updating user: " . mysqli_error($link);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .edit-form {
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .edit-form h2 {
            font-size: 20px;
            text-align: center;
            margin-bottom: 15px;
            color: #03747a;
        }
        .form-label {
            font-weight: 600;
            font-size: 14px;
        }
        .btn {
            width: 100%;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <div class="edit-form">
        <h2>Edit User Details</h2>
        <form method="POST">
            <div class="mb-2">
                <label class="form-label">Name</label>
                <input type="text" class="form-control form-control-sm" name="name" value="<?php echo $user['name']; ?>" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control form-control-sm" name="phone_no" value="<?php echo $user['phone_no']; ?>" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Category</label>
                <select class="form-select form-select-sm" name="category">
                    <option value="Staff" <?php if ($user['category'] == 'Staff') echo 'selected'; ?>>Staff</option>
                    <option value="Student" <?php if ($user['category'] == 'Student') echo 'selected'; ?>>Student</option>
                    <option value="Guest" <?php if ($user['category'] == 'Guest') echo 'selected'; ?>>Guest</option>
                </select>
            </div>
            <div class="mb-2">
                <label class="form-label">Email</label>
                <input type="email" class="form-control form-control-sm" name="email" value="<?php echo $user['email']; ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-primary btn-sm">Update</button>
            <a href="admin_userdetails.php" class="btn btn-secondary btn-sm">Cancel</a>
        </form>
    </div>

</body>
</html>
