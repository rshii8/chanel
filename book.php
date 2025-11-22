<?php
session_start();
include 'server.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and collect form inputs
    $full_name = mysqli_real_escape_string($db, $_POST['full_name']);
    $contact_number = mysqli_real_escape_string($db, $_POST['contact_number']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = mysqli_real_escape_string($db, $_POST['password']);
    $event_name = mysqli_real_escape_string($db, $_POST['event_name']);
    $event_date = mysqli_real_escape_string($db, $_POST['event_date']);
    $event_time = mysqli_real_escape_string($db, $_POST['event_time']);
    $members_count = mysqli_real_escape_string($db, $_POST['members_count']);
    $district = mysqli_real_escape_string($db, $_POST['district']);
    $municipality = mysqli_real_escape_string($db, $_POST['municipality']);
    $terms_agree = isset($_POST['terms_agree']) ? 1 : 0;

    // Compose location and default values
    $location = $municipality . ', ' . $district;
    $user_id = 1; // Placeholder user ID (you can implement actual login/session-based user)
    $band_id = 1; // Placeholder band ID (can be dynamic)
    $total_amount = 0; // To be computed
    $booking_status = 'PENDING';

    // Insert booking into the bookings_and_schedulings table
    $query = "INSERT INTO bookings_and_schedulings (
        user_id, event_name, start_time, event_date, band_id,
        booking_date, total_amount, location, booking_status
    ) VALUES (
        '$user_id', '$event_name', '$event_time', '$event_date', '$band_id',
        NOW(), '$total_amount', '$location', '$booking_status'
    )";

    // Optionally insert into a user table or log
    // $user_query = "INSERT INTO users (full_name, email, contact_number, password) VALUES (...)"

    if (mysqli_query($db, $query)) {
        $_SESSION['pending_message'] = "Your booking has been submitted and is pending review.";
    } else {
        $_SESSION['pending_message'] = "Error: Booking failed. " . mysqli_error($db);
    }

    header("Location: index.php");
    exit();
}
?>
