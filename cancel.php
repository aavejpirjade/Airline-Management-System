<?php
include 'db.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM bookings WHERE booking_id=$id";
    if($conn->query($sql)){
        $msg = "Ticket cancelled successfully!";
    } else {
        $msg = "Error cancelling ticket!";
    }
    header("Location: showBookings.php?message=".urlencode($msg));
    exit();
} else {
    header("Location: showBookings.php");
    exit();
}
?>
