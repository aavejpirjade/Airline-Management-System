<?php
include 'db.php';
include 'header.php';

// Show message if any
if(isset($_GET['message'])) {
    echo "<p class='msg'>".$_GET['message']."</p>";
}

// Get passengers with bookings
$result = mysqli_query($conn, "
    SELECT p.id as pid, p.name, p.roll, b.id as bid, b.flight_name, b.booking_date
    FROM passengers p
    LEFT JOIN bookings b ON p.id = b.passenger_id
    ORDER BY p.id
");
?>

<h2>Passengers & Bookings</h2>
<table border="1" cellpadding="10" cellspacing="0">
<tr>
    <th>Passenger</th>
    <th>Roll</th>
    <th>Flight</th>
    <th>Booking Date</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['roll']; ?></td>
    <td><?php echo $row['flight_name'] ?? '-'; ?></td>
    <td><?php echo $row['booking_date'] ?? '-'; ?></td>
    <td>
        <?php if($row['bid']) { ?>
        <a href="cancel.php?bid=<?php echo $row['bid']; ?>" 
           onclick="return confirm('Cancel this ticket?');" class="btn cancel">
           Cancel
        </a>
        <?php } else { echo '-'; } ?>
    </td>
</tr>
<?php } ?>
</table>
