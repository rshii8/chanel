<?php
session_start(); // Start the session to use session messages
include 'server.php'; // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize the input
    if (isset($_POST['booking_id']) && isset($_POST['status'])) {
        $booking_id = mysqli_real_escape_string($db, $_POST['booking_id']);
        $status = mysqli_real_escape_string($db, $_POST['status']);
        
        // Perform the database update
      $update_query = "UPDATE bookings_and_schedulings SET booking_status = '$status' WHERE booking_id = '$booking_id'";
  
        if (mysqli_query($db, $update_query)) {
            // Set a session message for success
            $_SESSION['status_update_message'] = "Booking status updated successfully.";
        } else {
            // Set a session message for failure
            $_SESSION['status_update_message'] = "Error: Failed to update booking status.";
        }
    } else {
        // Handle invalid request (missing parameters)
        $_SESSION['status_update_message'] = "Error: Invalid request. Please try again.";
    }
}

// Redirect back to the admin page or wherever needed
header("Location: admin.php"); // This ensures you go back to the admin page
exit();
?>
