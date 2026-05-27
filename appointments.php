<?php
session_start();
include("config.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

# DELETE
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM appointments WHERE id=$id");
    header("Location: appointments.php");
    exit();
}

# ADD
if(isset($_POST['add_appointment'])){
    $patient = $_POST['patient'];
    $doctor = $_POST['doctor'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    mysqli_query($conn,"INSERT INTO appointments
    (patient_name,doctor_name,app_date,app_time)
    VALUES ('$patient','$doctor','$date','$time')");

    header("Location: appointments.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <title>Appointment | Hospital Management</title>
        <link rel="stylesheet" href="assets/pages/js/css/appointments.css">
</head>

<body>

    <header>
        <h1>Appointment Management</h1>

        <div>
            <button onclick="location.href='dashboard.php'">Dashboard</button>
            <button onclick="history.back()">Back</button>
        </div>

    </header>


    <div class="form-container">

    <h2>Book Appointment</h2>

    <form method="POST">

            <select name="patient" required>

                    <option value="">Select Patient</option>

                    <?php
                    $patients = mysqli_query($conn,"SELECT name FROM patients");

                    while($p = mysqli_fetch_assoc($patients)){
                    echo "<option>".$p['name']."</option>";
                    }
                    ?>

            </select>


            <select name="doctor" required>

                <option value="">Select Doctor</option>

                <?php
                $doctors = mysqli_query($conn,"SELECT name,specialization FROM doctors");

                while($doc = mysqli_fetch_assoc($doctors)){
                echo "<option>".$doc['name']." (".$doc['specialization'].")</option>";
                }
                ?>

            </select>


            <input type="date" name="date" required>
            <input type="time" name="time" required>

            <button type="submit" name="add_appointment">
            Book Appointment
            </button>

    </form>

    </div>



    <div class="table-container">
    <h2>Appointment List</h2>
    <table border="1">

        <thead>

            <tr>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Action</th>
            </tr>

        </thead>

    <tbody>

    <?php
        $result = mysqli_query($conn,"SELECT * FROM appointments");

        while($row = mysqli_fetch_assoc($result)){

        echo "<tr>

        <td>".$row['patient_name']."</td>
        <td>".$row['doctor_name']."</td>
        <td>".$row['app_date']."</td>
        <td>".$row['app_time']."</td>

        <td>

        <a href='appointments.php?delete=".$row['id']."'
        onclick=\"return confirm('Cancel appointment?')\"class='delete-btn'>
        Cancel
        </a>

        </td>

        </tr>";

        }
    ?>

    </tbody>

    </table>

    </div>


</body>
</html>