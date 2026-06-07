<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reschedule Meeting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script>
        $(function() {
            $("#date").datepicker({
                dateFormat: 'yy-mm-dd',
                minDate: 0,
                changeMonth: true,
                changeYear: true,
                showOtherMonths: true,
                selectOtherMonths: true
            });
        });
    </script>

    <style>
        body {
            background-image: url(img/Meeting.jpeg);
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: rgba(255, 255, 255, 0.87);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            padding: 35px;
            width: 420px;
            color: black;
            text-align: center;
        }

        .form-label {
            font-weight: 500;
            text-align: left;
            display: block;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: none;
            padding: 12px;
            margin-bottom: 15px;
            background: rgba(186, 194, 202, 0.92);
            transition: 0.3s;
        }

        .btn {
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: rgb(37, 172, 216);
        }

        .btn-primary:hover {
            background-color: rgb(24, 166, 209);
        }

        .btn-secondary:hover {
            background-color: #bbb;
        }

        #date {
                width: 100%;
                padding: 14px 16px;
                margin: 12px 0;
                border: 1px solid #ddd;
                border-radius: 30px;
                font-size: 16px;
                transition: border-color 0.3s, box-shadow 0.3s;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            }

            /* Focus effect for better visibility */
            #date:focus {
                border-color: #007bff;
                box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
                outline: none;
            }

            /* jQuery UI Datepicker Custom Styling */
            .ui-datepicker {
                font-family: Arial, sans-serif;
                background-color: #fff;
                border: 1px solid #ccc;
                padding: 10px;
                border-radius: 10px;
                box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
            }

            /* Styling the calendar header */
            .ui-datepicker-header {
                background-color: #007bff;
                color: white;
                border-radius: 8px 8px 0 0;
                padding: 10px;
                font-weight: bold;
                text-align: center;
            }

            /* Style for the calendar cells */
            .ui-datepicker-calendar td {
                text-align: center;
                padding: 8px;
            }

            /* Highlight the selected date */
            .ui-datepicker-calendar .ui-state-highlight {
                background-color: #007bff !important;
                color: white !important;
                border-radius: 50%;
            }

            /* Hover effect on date */
            .ui-datepicker-calendar .ui-state-default:hover {
                background-color: #2d2d2d !important;
                color: white !important;
                border-radius: 50%;
            }
    </style>
</head>

<body>
    <div class="card">
        <h2 class="card-title">🔄 Reschedule Meeting</h2>
        <form method="POST" action="admin_reschedule_code.php">
            <?php
            require_once('connect.php');
            if (isset($_GET['meeting_id'])) {
                $meeting_id = $_GET['meeting_id'];
                $query = "SELECT * FROM meet_record_tb WHERE meeting_id = '$meeting_id'";
                $res = mysqli_query($link, $query);
                if ($row = mysqli_fetch_array($res)) {
            ?>
                <input type="hidden" name="meeting_id" value="<?php echo $row['meeting_id']; ?>">
                <label class="form-label">Meeting ID</label>
                <input type="text" class="form-control" value="<?php echo $row['meeting_id']; ?>" disabled>

                <label class="form-label">User ID</label>
                <input type="text" class="form-control" value="<?php echo $row['user_id']; ?>" autocomplete="off" disabled>

                <label class="form-label">Appointment Date</label>
                <input type="text" class="form-control" id="date" name="date" value="<?php echo $row['date']; ?>" autocomplete="off" required>

                <label class="form-label">Select Time Slot</label>
                <select class="form-select" name="time_slot" required>
                    <option value="" disabled>Select a time slot</option>
                    <?php 
                    $selected_time_slot = $row['time_slot'];
                    $time_slots = [
                        "09:30-09:45" => "09:30 - 09:45 AM",
                        "09:45-10:00" => "09:45 - 10:00 AM",
                        "10:00-10:15" => "10:00 - 10:15 AM",
                        "10:15-10:30" => "10:15 - 10:30 AM",
                        "10:30-10:45" => "10:30 - 10:45 AM",
                        "10:45-11:00" => "10:45 - 11:00 AM",
                        "11:00-11:15" => "11:00 - 11:15 AM",
                        "11:15-11:30" => "11:15 - 11:30 AM",
                        "11:30-11:45" => "11:30 - 11:45 AM",
                        "11:45-12:00" => "11:45 - 12:00 PM",
                        "12:15-12:30" => "12:15 - 12:30 PM",
                        "12:30-12:45" => "12:30 - 12:45 PM",
                        "12:45-01:00" => "12:45 - 01:00 PM",
                        "01:45-02:00" => "01:45 - 02:00 PM",
                        "02:00-02:15" => "02:00 - 02:15 PM",
                        "02:15-02:30" => "02:15 - 02:30 PM",
                        "02:30-02:45" => "02:30 - 02:45 PM",
                        "03:00-03:15" => "03:00 - 03:15 PM",
                        "03:15-03:30" => "03:15 - 03:30 PM",
                        "03:30-03:45" => "03:30 - 03:45 PM",
                        "03:45-04:00" => "03:45 - 04:00 PM"
                    ];

                    foreach ($time_slots as $value => $label) {
                        $selected = ($value == $selected_time_slot) ? "selected" : "";
                        echo "<option value='$value' $selected>$label</option>";
                    }
                    ?>
                </select>

                <label class="form-label">Purpose</label>
                <input type="text" class="form-control" name="purpose" value="<?php echo $row['purpose']; ?>" required>

                <label class="form-label">Meeting Mode</label>
                <select class="form-select" name="meeting_mode" required>
                    <option value="Online" <?php if ($row['meeting_mode'] == "Online") echo "selected"; ?>>Online</option>
                    <option value="In-person" <?php if ($row['meeting_mode'] == "In-person") echo "selected"; ?>>In-person</option>
                    <option value="Phone-Call" <?php if ($row['meeting_mode'] == "Phone-Call") echo "selected"; ?>>Phone Call</option>
                </select>

                <button type="submit" class="btn btn-primary">Reschedule</button>
            <?php } } ?>
        </form>
        <a href="admin_schedule_meeting.php" class="btn btn-secondary" style="margin-top:10px;">Cancel</a>
    </div>
</body>

</html>
