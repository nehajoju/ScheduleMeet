<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meeting Scheduler</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: white;
            padding: 20px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            color: #333;
        }

        .menu-btn {
            display: block;
            width: 100%;
            margin: 10px 0;
            padding: 12px;
            font-size: 16px;
            color: white;
            background-color: #007BFF;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .menu-btn:hover {
            background-color: #0056b3;
        }

        .menu-btn.schedule { background-color:rgb(94, 1, 57); }
        .menu-btn.schedule:hover { background-color:rgb(130, 6, 95); }

        .menu-btn.reschedule { background-color:rgb(15, 38, 61); }
        .menu-btn.reschedule:hover { background-color:rgb(33, 93, 188); }
    </style>
</head>
<body style="background-image: url('img/Meeting.jpeg'); background-size: cover; background-repeat: no-repeat; background-position: center;">
    <div class="container">
        <h1>Welcome to the Schedule Meet</h1>
        <button class="menu-btn reschedule" onclick="window.location.href='userreg.html'">User </button>
        <button class="menu-btn" onclick="window.location.href='principal_login.html'">Principal</button>
    </div>
</body>
</html>
