<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['name'])) {
    header('Location: userlogin.html');
    exit();
}

$user_id = $_SESSION['name']; // Ensure this matches the column type in the notifications table

// **Delete single notification**
if (isset($_GET['delete_id'])) {
    $notification_id = intval($_GET['delete_id']);
    $delete_query = "DELETE FROM notifications WHERE id = ? AND user_id = ?";
    $stmt_delete = mysqli_prepare($link, $delete_query);
    mysqli_stmt_bind_param($stmt_delete, "ii", $notification_id, $user_id);
    mysqli_stmt_execute($stmt_delete);
    header("Location: notifications.php");
    exit();
}

// **Clear all notifications**
if (isset($_GET['clear_all'])) {
    $clear_query = "DELETE FROM notifications WHERE user_id = ?";
    $stmt_clear = mysqli_prepare($link, $clear_query);
    mysqli_stmt_bind_param($stmt_clear, "i", $user_id);
    mysqli_stmt_execute($stmt_clear);
    header("Location: notifications.php");
    exit();
}

// **Auto-delete notifications older than 24 hours**
$delete_old_query = "DELETE FROM notifications WHERE user_id = ? AND created_at < NOW() - INTERVAL 1 DAY";
$stmt_delete_old = mysqli_prepare($link, $delete_old_query);
mysqli_stmt_bind_param($stmt_delete_old, "i", $user_id);
mysqli_stmt_execute($stmt_delete_old);

// **Fetch only the current user's notifications**
$query = "SELECT * FROM notifications WHERE user_id='$user_id' ORDER BY created_at DESC";
    $result = mysqli_query($link, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.05);
        }
        h2 {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            color: #222;
            margin-bottom: 20px;
        }
        .btn {
            padding: 8px 16px;
            font-size: 14px;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
        }
        .btn-danger:hover { background-color: #c82333; }
        .btn-warning:hover { background-color: #e0a800; }
        .btn-primary:hover { background-color: #0056b3; }
        .notifications-container { display: flex; flex-direction: column; gap: 12px; }
        .alert { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; border-radius: 6px; transition: all 0.3s ease-in-out; }
        .alert-info { background-color: #e7f3ff; color: #0056b3; border-left: 4px solid #007bff; }
        .alert-secondary { background-color: #f1f1f1; color: #555; border-left: 4px solid #999; }
        .alert p { margin: 0; font-size: 14px; font-weight: 500; }
        .alert small { font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mt-4">Your Notifications</h2>
        <a href="booking_dashboard.php" class="btn btn-danger mb-3">Exit</a>
        <a href="?clear_all=true" class="btn btn-warning mb-3" onclick="return confirm('Are you sure you want to clear all notifications?');">Clear All</a>

        <div class="notifications-container">
            <?php if (mysqli_num_rows($result) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <div id="notification-<?= $row['id'] ?>" class="alert <?= ($row['status'] == 'unread') ? 'alert-info' : 'alert-secondary' ?> d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1"><?= htmlspecialchars($row['message']) ?></p>
                            <small class="text-muted">Received: <?= htmlspecialchars($row['created_at']) ?></small>
                        </div>
                        <div>
                            <?php if ($row['status'] == 'unread') { ?>
                                <a href="mark_as_read.php?notification_id=<?= $row['id'] ?>" class="btn btn-sm btn-primary me-2">Mark as Read</a>
                            <?php } ?>
                            <a href="?delete_id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this notification?');">Delete</a>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="alert alert-secondary text-center">No notifications available.</div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
