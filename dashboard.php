<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Hospital Management</title>

    <link rel="stylesheet" href="assets/pages/js/css/dashboard.css">
</head>
<body>

    <!-- Top Header -->
    <header>
        <h1>Hospital Management System</h1>
        <a href="logout.php">
            
        <button>Logout</button>
        </a>
    </header>

    <!-- Main Content -->
    <div class="container">

        <div class="card" onclick="window.location.href='doctor.php'">
            <h2>Doctors</h2>
            <p>Manage Doctors</p>
        </div>

        <div class="card" onclick="window.location.href='patient.php'">
            <h2>Patients</h2>
            <p>Manage Patients</p>
        </div>

        <div class="card" onclick="window.location.href='appointments.php'">
            <h2>Appointments</h2>
            <p>View Appointments</p>
        </div>

        <div class="card" onclick="window.location.href='reports.php'">
            <h2>Reports</h2>
            <p>Hospital Reports</p>
        </div>

    </div>


    

</body>
</html>
