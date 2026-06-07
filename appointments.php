<?php
session_start();
require_once('connect.php');
if (isset($_SESSION['name'])) {
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Book Appointment</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <script>
            

            $(function() {
                $("#date").datepicker({
                    dateFormat: 'yy-mm-dd',
                    minDate: 0, // Disable past dates
                    changeMonth: true, // Enable month selection
                    changeYear: true, // Enable year selection
                    showOtherMonths: true, // Show dates from other months
                    selectOtherMonths: true // Allow selection of dates from other months
                });
            });
        </script>
        <style>
            /* Styling for the date input field */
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
                border-color:rgb(21, 22, 23);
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
                background-color:rgb(1, 6, 12);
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

            body {
                background-image: url(img/Meeting.jpeg);
                font-family: 'Poppins', sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
                background-size: cover;
            }

            .card {
                background: rgba(246, 247, 247, 0.87);
                backdrop-filter: blur(15px);
                border-radius: 15px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
                padding: 35px;
                width: 420px;
                color: black;
                text-align: center;
                transition: transform 0.3s ease-in-out;
            }

            /* .card:hover {
            transform: scale(1.02);
        } */

            .card-title {
                font-size: 24px;
                font-weight: bold;
                margin-bottom: 20px;
            }

            .form-label {
                font-weight: 500;
                color: black;
                text-align: left;
                display: block;
            }

            .form-control,
            .form-select {
                border-radius: 10px;
                border: none;
                padding: 12px;
                margin-bottom: 15px;
                background: rgba(134, 140, 151, 0.92);
                color: #333;
                transition: 0.3s;
            }

            .form-control::placeholder {
                color: rgba(15, 14, 14, 0.7);
            }

            .form-control:focus,
            .form-select:focus {
                background: rgba(255, 255, 255, 0.3);
                outline: none;
                box-shadow: 0 0 8px rgba(255, 255, 255, 0.5);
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
                border: none;
            }

            .btn-primary:hover {
                background-color: rgb(24, 166, 209);
                box-shadow: 0 0 10px rgba(255, 127, 179, 0.5);
            }

            .btn-secondary {
                background-color: #ddd;
                border: none;
                color: #333;
            }

            .btn-secondary:hover {
                background-color: #bbb;
            }
        </style>
    </head>


    <body>
        
        <div class="card">
            <h2 class="card-title">📅 Book an Appointment</h2>
            
            <form action="appointments_code.php" method="POST">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo $_SESSION['name']; ?>" required>



                <label for="date" class="form-label">Appointment Date:</label>
                <input type="text" class="form-control" id="date" name="date" required>

                <label for="time_slot" class="form-label">Select Time Slot</label>
                <select class="form-select" id="time_slot" name="time_slot" required>

                    <option value="" disabled >Select a time slot</option>
                    <option value="09:30-09:45">09:30 - 09:45 AM</option>
                    <option value="09:45-10:00">09:45 - 10:00 AM</option>
                    <option value="10:00-10:15">10:00 - 10:15 AM</option>
                    <option value="10:15-10:30">10:15 - 10:30 AM</option>
                    <option value="10:30-10:45">10:30 - 10:45 AM</option>
                    <option value="10:45-11:00">10:45 - 11:00 AM</option>
                    <option value="11:00-11:15">11:00 - 11:15 AM</option>
                    <option value="11:15-11:30">11:15 - 11:30 AM</option>
                    <option value="11:30-11:45">11:30 - 11:45 AM</option>
                    <option value="11:45-12:00">11:45 - 12:00 PM</option>
                    <option value="12:15-12:30">12:15 - 12:30 PM</option>
                    <option value="12:30-12:45">12:30 - 12:45 PM</option>
                    <option value="12:45-01:00">12:45 - 01:00 PM</option>
                    <option value="01:45-02:00">01:45 - 02:00 PM</option>
                    <option value="02:00-02:15">02:00 - 02:15 PM</option>
                    <option value="02:15-02:30">02:15 - 02:30 PM</option>
                    <option value="02:30-02:45">02:30 - 02:45 PM</option>
                    <option value="03:00-03:15">03:00 - 03:15 PM</option>                         
                    <option value="03:15-03:30">03:15 - 03:30 PM</option>
                    <option value="03:30-03:45">03:30 - 03:45 PM</option>
                    <option value="03:45-04:00">03:45 - 04:00 PM</option>
                </select>

                <label for="purpose" class="form-label">Purpose</label>
                <textarea class="form-control" id="purpose" name="purpose" rows="2" required></textarea>

                <label for="meeting_mode" class="form-label">Select Meeting Mode</label>
                <select class="form-select" id="meeting_mode" name="meeting_mode" required>
                <option value="" disabled>Select a mode</option>

                    <option value="Online">Online</option>
                    <option value="In-person">In-person</option>
                    <option value="Phone-Call">Phone Call</option>
                </select>

                <button type="submit" class="btn btn-primary">Book Appointment</button>
                <a href="booking_dashboard.php" class="btn btn-secondary">Cancel</a>

            </form>
        </div>
    </body>
    

    </html>

<?php
} else {
    header('Location: userlogin.html');
}
?>