<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bookings</title>
<link rel="stylesheet" href="css/style.css">
<style>
/* Cancel button style */
.btn.cancel {
    background: #ff8800;
    color: #fff;
    padding: 5px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
}
.btn.cancel:hover { opacity: 0.85; }

/* Optional: popup message */
.msg {
    position: fixed;
    top: 80px;
    right: 20px;
    padding: 15px 20px;
    border-radius: 10px;
    color: #fff;
    font-weight: 500;
    background: linear-gradient(135deg,#28a745,#218838);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    z-index: 9999;
}
</style>
</head>
<body>
<?php include 'header.php'; ?>

<section class="content">
<h2>All Bookings</h2>

<?php
// Show popup message if redirected from cancel.php
if(isset($_GET['message'])){
    echo "<p class='msg'>".htmlspecialchars($_GET['message'])."</p>";
}
?>

<table border="1" cellpadding="10" cellspacing="0">
<tr>
    <th>Booking ID</th>
    <th>Passenger</th>
    <th>Flight</th>
    <th>Seats</th>
    <th>Action</th> <!-- Added action column -->
</tr>

<?php
$res = $conn->query("SELECT b.booking_id, p.name, f.flight_number, b.seats_booked
FROM bookings b
JOIN passengers p ON b.passenger_id=p.passenger_id
JOIN flights f ON b.flight_id=f.flight_id");

while($row = $res->fetch_assoc()){
    echo "<tr>
        <td>{$row['booking_id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['flight_number']}</td>
        <td>{$row['seats_booked']}</td>
        <td>
            <a href='cancel.php?id={$row['booking_id']}' 
               onclick='return confirm(\"Are you sure you want to cancel this ticket?\");' 
               class='btn cancel'>Cancel</a>
        </td>
    </tr>";
}
?>
</table>
</section>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Footer Fixed Bottom</title>
<style>
  body {
    margin: 0;
    padding-bottom: 120px; /* prevent content overlap */
    font-family: Arial, sans-serif;
  }

  .site-footer {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff;
    padding: 20px 0;
    box-shadow: 0 -3px 10px rgba(0, 0, 0, 0.1);
    z-index: 1000;
  }

  .footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
  }

  .footer-left,
  .footer-right {
    flex: 1;
    min-width: 250px;
  }

  .footer-logo {
    width: 60px;
    height: auto;
    border-radius: 50%;
    border: 2px solid #fff;
    margin-bottom: 10px;
    display: block;
  }

  .footer-tagline {
    font-size: 16px;
    margin: 0;
    font-style: italic;
  }

  .footer-right p {
    margin: 4px 0;
  }

  .footer-right a {
    color: #ffeb3b;
    text-decoration: none;
  }

  .footer-right a:hover {
    text-decoration: underline;
  }

  /* Responsive */
  @media (max-width: 600px) {
    .footer-container {
      flex-direction: column;
      text-align: center;
    }

    .footer-left,
    .footer-right {
      flex: none;
    }

    .footer-logo {
      margin: 0 auto 10px auto;
    }
  }
</style>
</head>
<body>

<!-- Your page content goes here -->

<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-left">
      <img src="plane_logo.png" alt="SkyHigh Airlines Logo" class="footer-logo" />
      <p class="footer-tagline">SkyHigh Airlines – Elevating your travel experience.</p>
    </div>
    <div class="footer-right" style="background-color: #2c3e50; color: #ffffff; padding: 20px; text-align: center;">
  <p>&copy; <?php echo date("Y"); ?> SkyHigh Airlines. All rights reserved.</p>
  <p>Contact: <a href="mailto:support@skyhighairlines.com" style="color: #87CEEB; text-decoration: none;">support@skyhighairlines.com</a></p>
  <p>Created By <span style="color: #82C8E5;">Aavej Pirjade</span></p>
</div>

  </div>
</footer>

</body>
</html>


</body>
</html>
