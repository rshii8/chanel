<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'server.php'; // Handles DB connection and user auth

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['booking_id']) && isset($_POST['status'])) {
        $booking_id = $_POST['booking_id'];
        $status = $_POST['status'];

        $stmt = $db->prepare("UPDATE bookings_and_schedulings SET booking_status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $booking_id);

        if ($stmt->execute()) {
            $_SESSION['status_update_message'] = "Booking status updated successfully.";
        } else {
            $_SESSION['status_update_message'] = "Error: Failed to update booking status.";
        }

        $stmt->close();
    } else {
        $_SESSION['status_update_message'] = "Error: Invalid request. Please try again.";
    }

    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BandSync Admin Dashboard</title>
<style>
body {
  background-image: url('assets/img/front.jpg'); /* Replace with your image path */
  background-size: cover;
  background-repeat: no-repeat;
  background-attachment: fixed;
  background-position: center;
  font-family: Arial, sans-serif;
}

</style>
<style>
body::before {
  content: "";
  background: rgba(0, 0, 0, 0.5); /* dark overlay */
  position: fixed;
  top: 0;
  left: 0;
  height: 100%;
  width: 100%;
  z-index: -1;
}
</style>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="ADMIN.css">
  <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
  <!-- Sidebar -->
  <nav id="navmenu" class="sidebar">
    <h2>Admin Menu</h2>
    <ul>
      <li><a href="#" onclick="handleAdminChoice(1)"><i class="bi bi-house navicon"></i><span>DASHBOARD</span></a></li>
      <li><a href="#" onclick="handleAdminChoice(2)"><i class="bi bi-calendar-check navicon"></i><span>BOOKINGS, SCHEDULING & PAYMENT</span></a></li>
      <li><a href="#" onclick="handleAdminChoice(3)"><i class="bi bi-star navicon"></i><span>RATINGS</span></a></li>
      <li><a href="#" onclick="handleAdminChoice(4)"><i class="bi bi-box-arrow-right navicon"></i><span>LOG OUT</span></a></li>
    </ul>
  </nav>

  <!-- Main Content -->
  <div class="main-content">
    <h1 style="color: white">Welcome, <?php ?>!</h1>

    <!-- Dashboard -->
    <div class="dashboard-container" id="dashboard" style="display: none;">
      <h1 style="color: white">Dashboard Overview</h1>
      <div class="section-card">
        <h3>Booking Progress by Municipality</h3>
        <div class="progress">
          <span class="skill"><span>Municipality of Tubigon</span> <i class="val">80%</i></span>
          <div class="progress-bar-wrap"><div class="progress-bar" style="width: 80%;"></div></div>
        </div>
        <div class="progress">
          <span class="skill"><span>Municipality of Clarin</span> <i class="val">90%</i></span>
          <div class="progress-bar-wrap"><div class="progress-bar" style="width: 90%;"></div></div>
        </div>
        <div class="progress">
          <span class="skill"><span>Municipality of Loon</span> <i class="val">55%</i></span>
          <div class="progress-bar-wrap"><div class="progress-bar" style="width: 55%;"></div></div>
        </div>
      </div>

      <div class="section-card">
        <h3>Visit and Sales Statistics</h3>
        <canvas id="salesChart" width="400" height="200"></canvas>
      </div>
    </div>

    <!-- Booking Section -->
<div class="section-card" id="booking-scheduling-payment" style="display: none;">
  <h3>Booking and Scheduling Information</h3>

  <?php
include 'server.php'; // or db.php

$query = "SELECT * FROM bookings_and_schedulings ORDER BY booking_date DESC";
$result = mysqli_query($db, $query);
?>

<div class="table-wrapper">
  <table class="booking-table" style="border: 2px solid #ddd; border-collapse: collapse; width: 100%;">
    <thead>
      <tr>
        <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">NAME</th>
        <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">CONTACT NUMBER</th>
        <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">EVENT NAME</th>
        <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">EVENT DATE</th>
        <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">EVENT TIME</th>
        <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">NUMBER OF MEMBERS</th>
        <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">DISTRICT</th>
        <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">MUNICIPALITY</th>
        <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">STATUS</th>
      </tr>
    </thead>

    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
          <td style="text-align: center;"><?= htmlspecialchars($row['full_name']) ?></td>
          <td style="text-align: center;"><?= htmlspecialchars($row['contact_number']) ?></td>
          <td style="text-align: center;"><?= htmlspecialchars($row['event_name']) ?></td>
          <td style="text-align: center;"><?= htmlspecialchars($row['event_date']) ?></td>
          <td style="text-align: center;"><?= date("g:i A", strtotime($row['start_time'])) ?></td>
          <td style="text-align: center;"><?= htmlspecialchars($row['members_count']) ?></td>
          <td style="text-align: center;"><?= htmlspecialchars(explode(', ', $row['location'])[1]) ?></td>
          <td style="text-align: center;"><?= htmlspecialchars(explode(', ', $row['location'])[0]) ?></td>
          <td style="text-align: center;">
            <form method="POST" action="update_status.php">
              <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
              <select name="status" class="form-select">
                <option value="PENDING" <?= $row['booking_status'] == 'PENDING' ? 'selected' : '' ?>>Pending</option>
                <option value="CONFIRM" <?= $row['booking_status'] == 'CONFIRM' ? 'selected' : '' ?>>Confirm</option>
                <option value="ACCEPTED" <?= $row['booking_status'] == 'ACCEPTED' ? 'selected' : '' ?>>Accepted</option>
                <option value="REJECTED" <?= $row['booking_status'] == 'REJECTED' ? 'selected' : '' ?>>Rejected</option>
              </select>
              <button type="submit" class="btn btn-sm btn-primary mt-1">Update</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</div>
<!-- Ratings & Feedback Section -->
<div class="section-card" id="ratings-feedback">
  <h3>Ratings & Feedback</h3>

  <div class="rating-summary">
    <div class="stars">★★★★☆</div>
    <p class="score">4.5/5 - Based on 120 reviews</p>
  </div>

  <div class="feedback-section">
    <h4>What people are saying:</h4>
    <ul class="feedback-list">
      <li>"Amazing performance, the crowd loved it!" – <span>John D.</span></li>
      <li>"Fantastic coordination, can't wait to see you again!" – <span>Sarah K.</span></li>
      <li>"The band's energy was contagious, keep it up!" – <span>Mark S.</span></li>
    </ul>
  </div>

  <!-- Carousel with size adjustments -->
  <div class="carousel-wrapper">
  <div id="carouselExampleCaptions" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="image-container">
          <img src="assets/img/bestband.jpg" class="d-block mx-auto carousel-img" alt="BEST BAND">
        </div>
        <div class="custom-caption-below">
          <h5>Best Band Award</h5>
          <p>Recognized for overall excellence in 2024 festival.</p>
        </div>
      </div>
      <div class="carousel-item">
        <div class="image-container">
          <img src="assets/img/bestlive.jpg" class="d-block mx-auto carousel-img" alt="BEST LIVE">
        </div>
        <div class="custom-caption-below">
          <h5>Best Live Performance</h5>
          <p>Crowd favorite at the community night.</p>
        </div>
      </div>
      <div class="carousel-item">
        <div class="image-container">
          <img src="assets/img/top.jpg" class="d-block mx-auto carousel-img" alt="TOP PERFORMER">
        </div>
        <div class="custom-caption-below">
          <h5>Top Performer</h5>
          <p>Awarded for exceptional musical coordination.</p>
        </div>
      </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</div>

<!-- Style -->
<style>
.carousel-wrapper {
  max-width: 800px;
  margin: 40px auto;
  border-radius: 10px;
  overflow: hidden;
}

.image-container {
  background-color:rgb(14, 1, 1); /* Light gray background */
  display: flex;
  justify-content: center;
  align-items: center;
  height: 260px;
}

.carousel-img {
  max-height: 240px;
  object-fit: contain;
  border-radius: 5px;
}

.custom-caption-below {
  text-align: center;
  margin-top: 10px;
}

.custom-caption-below h5,
.custom-caption-below p {
  color: black;
  font-weight: bold;
  text-shadow:
    -1px -1px 0 gold,
    1px -1px 0 gold,
    -1px 1px 0 gold,
    1px 1px 0 gold;
}

@media (max-width: 768px) {
  .image-container {
    height: 180px;
  }

  .carousel-img {
    max-height: 160px;
  }

  .custom-caption-below h5 {
    font-size: 1rem;
  }

  .custom-caption-below p {
    font-size: 0.85rem;
  }
}
</style>


<!-- Add this CSS to your <style> block or external stylesheet -->
<style>
.carousel-wrapper {
  max-width: 700px;
  margin: 30px auto;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
}

.carousel-wrapper .carousel-inner img {
  height: 350px;
  object-fit: cover;
}

.carousel-caption h5 {
  font-size: 1.2rem;
  font-weight: bold;
}

.carousel-caption p {
  font-size: 0.95rem;
}
</style>


  <script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['January', 'February', 'March', 'April', 'May', 'June'],
        datasets: [{
          label: 'Sales',
          data: [12, 19, 3, 5, 2, 3],
          backgroundColor: 'rgba(75, 192, 192, 0.2)',
          borderColor: 'rgba(75, 192, 192, 1)',
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: { beginAtZero: true }
        }
      }
    });

    function handleAdminChoice(choice) {
      document.getElementById('dashboard').style.display = 'none';
      document.getElementById('booking-scheduling-payment').style.display = 'none';
      document.getElementById('ratings-feedback').style.display = 'none';

      switch(choice) {
        case 1: document.getElementById('dashboard').style.display = 'block'; break;
        case 2: document.getElementById('booking-scheduling-payment').style.display = 'block'; break;
        case 3: document.getElementById('ratings-feedback').style.display = 'block'; break;
        case 4: logOut(); break;
      }
    }

    function logOut() {
      if (confirm("Are you sure you want to log out?")) {
        window.location.href = 'logout.php';
      } else {
        handleAdminChoice(1);
        alert("You are still logged in.");
      }
    }

    window.onload = () => handleAdminChoice(1);
  </script>
<?php
if (isset($_SESSION['status_update_message'])) {
    echo '<p>' . $_SESSION['status_update_message'] . '</p>';
    unset($_SESSION['status_update_message']); // Clear the message after displaying
}
?>
<!-- Bootstrap JS (required for carousel functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
