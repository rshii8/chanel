
<?php
session_start();
include 'server.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BandSync Admin Dashboard</title>
  <link rel="stylesheet" href="ADMIN.css">
</head>
<body>

<h2>Admin Dashboard - Bookings Management</h2>

<!-- Filter Form -->
<form method="GET" style="margin-bottom: 20px;">
  <label for="filter">Filter by Status:</label>
  <select name="status" onchange="this.form.submit()">
    <option value="">All</option>
    <option value="PENDING" <?php if (isset($_GET['status']) && $_GET['status'] == 'PENDING') echo 'selected'; ?>>Pending</option>
    <option value="APPROVED" <?php if (isset($_GET['status']) && $_GET['status'] == 'APPROVED') echo 'selected'; ?>>Approved</option>
    <option value="REJECTED" <?php if (isset($_GET['status']) && $_GET['status'] == 'REJECTED') echo 'selected'; ?>>Rejected</option>
  </select>
</form>

<table class="table" border="1" cellpadding="10" cellspacing="0">
  <thead>
    <tr>
      <th>User ID</th>
      <th>Event Name</th>
      <th>Event Date</th>
      <th>Start Time</th>
      <th>Location</th>
      <th>Total Amount</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $filter = isset($_GET['status']) ? $_GET['status'] : '';
    $query = "SELECT * FROM bookings_and_schedulings";
    if ($filter) {
        $query .= " WHERE booking_status='$filter'";
    }
    $result = mysqli_query($db, $query);

    if (!$result) {
        echo "<tr><td colspan='8'>Query failed: " . mysqli_error($db) . "</td></tr>";
    } else {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['user_id']}</td>";
            echo "<td>{$row['event_name']}</td>";
            echo "<td>{$row['event_date']}</td>";
            echo "<td>{$row['start_time']}</td>";
            echo "<td>{$row['location']}</td>";
            echo "<td>{$row['total_amount']}</td>";
            echo "<td>{$row['booking_status']}</td>";
            echo "<td>
                <form method='POST' action='update_status.php' style='display:inline;'>
                  <input type='hidden' name='id' value='{$row['Booking_ID']}'>
                  <select name='status' onchange='this.form.submit()'>
                    <option value='PENDING' ".($row['booking_status'] == 'PENDING' ? 'selected' : '').">Pending</option>
                    <option value='APPROVED' ".($row['booking_status'] == 'APPROVED' ? 'selected' : '').">Approved</option>
                    <option value='REJECTED' ".($row['booking_status'] == 'REJECTED' ? 'selected' : '').">Rejected</option>
                  </select>
                </form>
              </td>";
            echo "</tr>";
        }
    }
    ?>
  </tbody>
</table>

</body>
</html>
