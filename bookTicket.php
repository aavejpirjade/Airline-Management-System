<?php 
include 'db.php';

$message = '';

if(isset($_POST['submit'])){
    $pid = $_POST['passenger_id'];
    $fid = $_POST['flight_id'];
    $seats = $_POST['seats'];

    // Check if enough seats are available
    $res = $conn->query("SELECT seats_available FROM flights WHERE flight_id=$fid");
    $row = $res->fetch_assoc();
    if($row['seats_available'] >= $seats){
        $conn->query("INSERT INTO bookings(passenger_id, flight_id, seats_booked) VALUES($pid, $fid, $seats)");
        $conn->query("UPDATE flights SET seats_available = seats_available - $seats WHERE flight_id = $fid");
        $message = "Ticket booked successfully!";
    } else {
        $message = "Not enough seats available!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Ticket</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'header.php'; ?>
<section class="content">
    <h2 style="color:#1e3c72; margin-bottom:20px;">Book Ticket</h2>

    <?php 
    $class = (strpos($message,'Error') !== false) ? 'msg error' : 'msg success';
    if(isset($message) && $message != '') {
        echo "<p class='$class' style='font-weight:600; color:#1e3c72;'>{$message}</p>";
    } 
    ?>

    <form method="POST" class="book-form">
        <div class="form-group">
            <label for="passenger_id">Passenger:</label>
            <select name="passenger_id" id="passenger_id" required>
                <option value="">Select Passenger</option>
                <?php 
                $res = $conn->query("SELECT * FROM passengers");
                while($row = $res->fetch_assoc()){
                    echo "<option value='{$row['passenger_id']}'>{$row['name']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="flight_id">Flight:</label>
            <select name="flight_id" id="flight_id" required>
                <option value="">Select Flight</option>
                <?php 
                $res = $conn->query("SELECT * FROM flights");
                while($row = $res->fetch_assoc()){
                    echo "<option value='{$row['flight_id']}'>{$row['flight_number']} ({$row['departure']} → {$row['arrival']})</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="seats">Seats:</label>
            <input type="number" name="seats" id="seats" min="1" required>
        </div>

        <button type="submit" name="submit" class="btn-submit">Book Ticket</button>
    </form>

<style>
/* Add Passenger / Book Ticket form with classic navy + light green button */
.book-form {
    display: flex;
    flex-direction: column;
    background: #1e3c72; /* classic navy blue background */
    padding: 30px 25px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    color: #fff; /* white text */
}

.form-group {
    margin-bottom: 18px;
}

.book-form label {
    display: block;
    font-weight: 500;
    color: #fff;
    margin-bottom: 6px;
}

.book-form select,
.book-form input {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 16px;
    background: #f0f4f8; /* light input background for contrast */
    color: #1e3c72;
    transition: 0.3s;
}

.book-form select:focus,
.book-form input:focus {
    outline: none;
    border-color: #32cd32; /* light green focus border */
    box-shadow: 0 0 8px rgba(50,205,50,0.4);
}

.btn-submit {
    padding: 12px 0;
    border: none;
    border-radius: 8px;
    font-size: 18px;
    font-weight: 600;
    background: #32cd32; /* light green button */
    color: #1e3c72; /* navy text */
    cursor: pointer;
    transition: all 0.3s;
}

.btn-submit:hover {
    background: #28a428; /* darker green on hover */
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

/* Responsive */
@media screen and (max-width: 640px){
    .btn-submit {
        font-size: 16px;
        padding: 10px 0;
    }
}
</style>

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
