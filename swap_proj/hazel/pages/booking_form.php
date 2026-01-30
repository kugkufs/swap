<?php
// booking_form.php
// Purpose: Create a NEW booking
// Facility ID and Facility Name are passed from the homepage (homepage.php) via URL

session_start();

// User details should come from login session
$requester_name = $_SESSION['name'] ?? '';
$requester_role = $_SESSION['role'] ?? ''; // 'student' / 'supervisor' / 'admin'

if ($requester_name === '' || $requester_role === '') {
    die("Error: You must be logged in to make a booking.");
}

$facility_id   = $_GET['facility_id'] ?? '';
$facility_name = $_GET['facility_name'] ?? '';

if ($facility_id === '' || $facility_name === '') {
    die("Error: Facility not selected.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Create Booking</title>
</head>

<body>

    <nav>
        <div class="title">Advanced Manufacturing Centre</div>
        <ul class="nav-links">
            <li><a href="homepage.php">Facilities</a></li>
            <li><a href="user_bookings.php">My Bookings</a></li>
            <li><a href="#">Profile</a></li>
        </ul>
    </nav>

    <div class="form-container">
        <h1>Facility Booking</h1>

        <form method="POST" action="/swap_proj/hazel/booking_action.php">

            <!-- Logged-in User (READ-ONLY for clarity) -->
            <label for="requester_display">Requester</label>
            <input type="text"
                   id="requester_display"
                   value="<?php echo htmlspecialchars($requester_name . ' (' . $requester_role . ')'); ?>"
                   readonly>

            <!-- Sent to backend from session (not editable) -->
            <input type="hidden"
                   name="requester_name"
                   value="<?php echo htmlspecialchars($requester_name); ?>">

            <input type="hidden"
                   name="requester_role"
                   value="<?php echo htmlspecialchars($requester_role); ?>">

            <!-- Facility Name shown to user (READ-ONLY for usability) -->
            <label for="facility_display">Facility</label>
            <input type="text"
                   id="facility_display"
                   value="<?php echo htmlspecialchars($facility_name); ?>"
                   readonly>

            <!-- Facility ID is used internally by the system -->
            <input type="hidden"
                   name="facility_id"
                   value="<?php echo htmlspecialchars($facility_id); ?>">

            <!-- Facility location/name snapshot for the DB -->
            <input type="hidden"
                   name="facility_location"
                   value="<?php echo htmlspecialchars($facility_name); ?>">

            <div class="helper-text">
                Facility is selected from the homepage and cannot be changed here.
            </div>

            <!-- Booking date -->
            <label for="booking_date">Booking Date</label>
            <input type="date"
                   id="booking_date"
                   name="booking_date"
                   required>

            <!-- Start time -->
            <label for="start_time">Start Time</label>
            <input type="time"
                   id="start_time"
                   name="start_time"
                   min="09:00"
                   max="18:00"
                   required>

            <!-- End time -->
            <label for="end_time">End Time</label>
            <input type="time"
                   id="end_time"
                   name="end_time"
                   min="09:00"
                   max="18:00"
                   required>

            <!-- Purpose of booking -->
            <label for="purpose">Purpose</label>
            <input type="text"
                   id="purpose"
                   name="purpose"
                   placeholder="e.g. Project work / Training session"
                   required>

            <!-- Urgency -->
            <label for="purpose_tag">Urgency</label>
            <select id="purpose_tag" name="purpose_tag" required>
                <option value="normal" selected>Not urgent</option>
                <option value="urgent">Urgent</option>
            </select>

            <!-- Submit booking -->
            <input type="submit" value="Submit Booking">

        </form>
    </div>

</body>
</html>
