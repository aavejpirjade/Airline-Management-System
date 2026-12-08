<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Airline Home</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Home page specific styling */
        .hero {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            padding: 80px 20px 40px 20px;
            text-align: center;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .hero img.logo {
            width: 120px;
            margin-bottom: 20px;
            border-radius: 50%;
            border: 3px solid #fff;
        }

        .hero h2 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 18px;
            max-width: 700px;
            margin: 0 auto 20px auto;
            line-height: 1.5;
        }

        .team-table {
            width: 100%;
            max-width: 800px;
            margin: 30px auto;
            border-collapse: collapse;
        }

        .team-table th,
        .team-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        .team-table th {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
        }

        .team-photo {
            display: block;
            margin: 30px auto;
            max-width: 600px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <section class="hero">
        <img src="plane_logo.png" class="logo" alt="Airline Logo">
        <h2>Welcome to SkyHigh Airlines</h2>
        <p>Providing world-class airline services connecting cities across the globe. Book flights, manage passengers,
            and view bookings with ease.</p>
        <img src="plane_img2.jpg" class="hero-img" alt="Airline Image">
    </section>

    <section class="content">
        <!--     
<h2>About Our Team</h2>

<table class="team-table">
    <tr>
        <th>Name</th>
        <th>Roll Number</th>
    </tr>
    <tr>
        <td>Kore Kaveri Siddharam</td>
        <td>CO-204</td>
    </tr>
    <tr>
        <td>Patel Saba Raju</td>
        <td>CO-221</td>
    </tr>
    <tr>
        <td>Yangandul Gayatri Ambadas</td>
        <td>CO-229</td>
    </tr>
    <tr>
        <td>Atharva Somlingayya Swami</td>
        <td>CO-239</td>
    </tr>
    <tr>
        <td>Aavej Ashraf Pirjade</td>
        <td>CO-250</td>
    </tr>
    
</table> -->

        <section class="project-details">
            <h2>Project Details</h2>
            <div class="project-card">
                <h3>SkyHigh Airlines Management System</h3>
                <p class="description">
                    A comprehensive airline management platform that enables users to book flights, manage passengers,
                    view flight schedules, and maintain bookings with ease and efficiency.
                </p>
                <h4>Objectives:</h4>
                <ul>
                    <li>Provide a seamless flight booking experience for passengers.</li>
                    <li>Maintain real-time flight and seat availability data.</li>
                    <li>Allow easy management of passenger and booking information.</li>
                    <li>Ensure secure and reliable data handling.</li>
                    <li>Design a user-friendly interface with responsive design.</li>
                </ul>
                <h4>Technologies Used:</h4>
                <p>PHP, XAMPP, MySQL, HTML5, CSS3</p>
            </div>
        </section>


        <img src="mid_img.jpg" class="team-photo" alt="Group Photo (coming soon)">
    </section>



    <?php include 'footer.php'; ?>

</body>

</html>