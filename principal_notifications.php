<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['username'])) {
    header('Location: principal_login.html');
    exit();
}

// **Mark notification as read**
if (isset($_GET['mark_read_id'])) {
    $notification_id = intval($_GET['mark_read_id']);
    $update_query = "UPDATE re_notifications SET status = 'Read' WHERE id = ?";
    $stmt_update = mysqli_prepare($link, $update_query);
    mysqli_stmt_bind_param($stmt_update, "i", $notification_id);
    mysqli_stmt_execute($stmt_update);
    header("Location: principal_notifications.php");
    exit();
}

// **Delete single notification**
if (isset($_GET['delete_id'])) {
    $notification_id = intval($_GET['delete_id']);
    $delete_query = "DELETE FROM re_notifications WHERE id = ?";
    $stmt_delete = mysqli_prepare($link, $delete_query);
    mysqli_stmt_bind_param($stmt_delete, "i", $notification_id);
    mysqli_stmt_execute($stmt_delete);
    header("Location: principal_notifications.php");
    exit();
}

// **Clear all notifications**
if (isset($_GET['clear_all'])) {
    $clear_query = "DELETE FROM re_notifications";
    mysqli_query($link, $clear_query);
    header("Location: principal_notifications.php");
    exit();
}

// **Auto-delete notifications older than 24 hours**
$delete_old_query = "DELETE FROM re_notifications WHERE created_at < NOW() - INTERVAL 1 DAY";
mysqli_query($link, $delete_old_query);

// **Fetch all notifications**
$query = "SELECT * FROM re_notifications ORDER BY created_at DESC";
$result = mysqli_query($link, $query);

// **Fetch unread notification count**
$unread_query = "SELECT COUNT(*) AS unread_count FROM re_notifications WHERE status = 'Unread'";
$unread_result = mysqli_query($link, $unread_query);
$unread_row = mysqli_fetch_assoc($unread_result);
$unread_count = $unread_row['unread_count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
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
            text-align: center;
            margin-bottom: 20px;
        }

        .btn {
            margin-bottom: 10px;
        }

        .notifications-container {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .alert {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            border-radius: 6px;
        }

        .alert-info {
            background-color: #e7f3ff;
            color: #0056b3;
        }

        .alert-secondary {
            background-color: #f1f1f1;
            color: #555;
        }

        .alert-unread {
            background-color: #fef5e7;
            color: #d35400;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Principal Notifications</h2>
        <a href="principaldashboard.php" class="btn btn-danger">Exit</a>
        <a href="?clear_all=true" class="btn btn-warning" onclick="return confirm('Are you sure you want to clear all notifications?');">Clear All</a>

        <div class="notifications-container">
            <?php if (mysqli_num_rows($result) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <div class="alert <?= ($row['status'] === 'Unread') ? 'alert-unread' : 'alert-info'; ?> d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1"> <?= htmlspecialchars($row['message']) ?> </p>
                            <small class="text-muted"> <?= htmlspecialchars($row['created_at']) ?> </small>
                        </div>
                        <div>
                            <?php if ($row['status'] === 'Unread') { ?>
                                <a href="?mark_read_id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Mark as Read</a>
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