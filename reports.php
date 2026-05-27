<?php
include("config.php");

// Total counts
$p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM patients"))['t'];
$d = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM doctors"))['t'];
$a = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM appointments"))['t'];

// Filter
$where = "";
if(isset($_POST['date']) && $_POST['date'] != ""){
    $date = $_POST['date'];
    $where = "WHERE app_date='$date'";
}

$result = mysqli_query($conn,"SELECT * FROM appointments $where");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Reports</title>

    <!-- Tumhari existing CSS file -->
    <link rel="stylesheet" href="assets/pages/js/css/reports.css">
</head>

<body>

<header>
    <h1>Hospital Reports</h1>

    <div>
        <button onclick="location.href='dashboard.php'">Dashboard</button>
        <button onclick="history.back()">Back</button>
    </div>
</header>


<div class="reports-container">

    <!-- Summary Cards -->
    <div class="report-cards">

        <div class="report-card">
            <h4>Total Patients</h4>
            <h2><?php echo $p; ?></h2>
        </div>

        <div class="report-card">
            <h4>Total Doctors</h4>
            <h2><?php echo $d; ?></h2>
        </div>

        <div class="report-card">
            <h4>Total Appointments</h4>
            <h2><?php echo $a; ?></h2>
        </div>

    </div>

    <!-- Filter -->
    <form method="POST" class="report-filter">
        <input type="date" name="date">
        <button type="submit">Filter</button>
    </form>

    <!-- Print -->
    <button class="print-btn" onclick="window.print()">Print Report</button>


    <!-- Table -->
    <div class="table-container">
        <h2>Appointment Report</h2>

        <table>
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)){ ?>
                <tr>
                    <td><?php echo $row['patient_name']; ?></td>
                    <td><?php echo $row['doctor_name']; ?></td>
                    <td><?php echo $row['app_date']; ?></td>
                    <td><?php echo $row['app_time']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>