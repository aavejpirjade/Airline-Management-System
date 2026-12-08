<header>
    <h1>✈ SkyHigh Airlines</h1>
    <nav>
        <a href="index.php" class="<?=basename($_SERVER['PHP_SELF'])=='index.php'?'active':'';?>">Home</a>
        <a href="showFlights.php" class="<?=basename($_SERVER['PHP_SELF'])=='showFlights.php'?'active':'';?>">Flights</a>
        <a href="addPassenger.php" class="<?=basename($_SERVER['PHP_SELF'])=='addPassenger.php'?'active':'';?>">Add Passenger</a>
        <a href="bookTicket.php" class="<?=basename($_SERVER['PHP_SELF'])=='bookTicket.php'?'active':'';?>">Book Ticket</a>
        <a href="showBookings.php" class="<?=basename($_SERVER['PHP_SELF'])=='showBookings.php'?'active':'';?>">Bookings</a>
    </nav>
</header>
