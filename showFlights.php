<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Flights</title>
<link rel="stylesheet" href="css/style.css">
<style>
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    padding: 12px 15px;
    border: 1px solid #ccc;
    text-align: left;
}
th {
    background: linear-gradient(90deg, #1e90ff, #00bfff);
    color: #fff;
}
tr:nth-child(even) {
    background: #f2f2f2;
}
tr:hover {
    background: #d0e6ff; /* hover effect */
}
</style>
</head>
<body>
<?php include 'header.php'; ?>

<section class="content">
<h2>All Flights</h2>
<table>
<tr>
    <th>Flight ID</th>
    <th>Flight Number</th>
    <th>Departure</th>
    <th>Arrival</th>
    <th>Seats Available</th>
    <th>Price (₹)</th> <!-- Added Price column -->
</tr>
<?php
$res = $conn->query("SELECT * FROM flights ORDER BY flight_number ASC");
while($row = $res->fetch_assoc()){
    echo "<tr>
        <td>{$row['flight_id']}</td>
        <td>{$row['flight_number']}</td>
        <td>{$row['departure']}</td>
        <td>{$row['arrival']}</td>
        <td>{$row['seats_available']}</td>
        <td>{$row['price']}</td> <!-- Show price -->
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
