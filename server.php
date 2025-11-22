<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Connect to the database
$db = mysqli_connect('localhost', 'root', '', 'band');

// Check DB connection
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize errors array
$errors = array();

// REGISTER USER
if (isset($_POST['reg_user'])) {
    $username   = mysqli_real_escape_string($db, $_POST['username']);
    $email      = mysqli_real_escape_string($db, $_POST['email']);
    $password_1 = mysqli_real_escape_string($db, $_POST['password_1']);
    $password_2 = mysqli_real_escape_string($db, $_POST['password_2']);

    if (empty($username)) array_push($errors, "Username is required");
    if (empty($email)) array_push($errors, "Email is required");
    if (empty($password_1)) array_push($errors, "Password is required");
    if ($password_1 !== $password_2) array_push($errors, "Passwords do not match");

    if (count($errors) === 0) {
        $query = "INSERT INTO users (username, email, password) VALUES('$username', '$email', '$password_1')";
        if (mysqli_query($db, $query)) {
            $_SESSION['success'] = "Registration successful! Please log in.";
            header('location: login.php');
        } else {
            array_push($errors, "Database error: " . mysqli_error($db));
        }
    }
}

// LOGIN USER
if (isset($_POST['login_user'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    if (empty($username)) array_push($errors, "Username is required");
    if (empty($password)) array_push($errors, "Password is required");

    if (count($errors) === 0) {
        // Admin login
        $admin_check = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
        $admin_result = mysqli_query($db, $admin_check);
        if ($admin_result && mysqli_num_rows($admin_result) == 1) {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'admin';
            header('location: admin.php');
            exit();
        }

        // User login
        $user_check = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $user_result = mysqli_query($db, $user_check);
        if ($user_result && mysqli_num_rows($user_result) == 1) {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'user';

            // Check for existing pending booking
            $check_booking = "SELECT * FROM bookings WHERE username='$username' AND status='pending'";
            $booking_result = mysqli_query($db, $check_booking);
            if ($booking_result && mysqli_num_rows($booking_result) > 0) {
                $_SESSION['pending_message'] = "You already booked and your status is <strong>pending</strong>.";
            }

            $_SESSION['success'] = "Logged in successfully!";
            header('location: index.php');
            exit();
        }

        array_push($errors, "Wrong username/password combination");
    }
}

// BOOKING FORM
if (isset($_POST['book_band'])) {
    if (!isset($_SESSION['username'])) {
        array_push($errors, "You must be logged in to book.");
    } else {
        $username   = $_SESSION['username'];
        $event_date = mysqli_real_escape_string($db, $_POST['event_date']);
        $event_type = mysqli_real_escape_string($db, $_POST['event_type']);
        $location   = mysqli_real_escape_string($db, $_POST['location']);
        $message    = mysqli_real_escape_string($db, $_POST['message']);

        if (empty($event_date)) array_push($errors, "Event date is required");
        if (empty($event_type)) array_push($errors, "Event type is required");
        if (empty($location)) array_push($errors, "Location is required");

        if (count($errors) === 0) {
            $insert_booking = "INSERT INTO bookings (username, event_date, event_type, location, message, status)
                               VALUES ('$username', '$event_date', '$event_type', '$location', '$message', 'pending')";
            if (mysqli_query($db, $insert_booking)) {
                $_SESSION['success'] = "Booking submitted successfully!";
                header('location: index.php');
                exit();
            } else {
                array_push($errors, "Database error: " . mysqli_error($db));
            }
        }
    }
}
?>
