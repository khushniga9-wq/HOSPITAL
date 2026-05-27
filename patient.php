<?php
session_start();
include("config.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

# DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM patients WHERE id=$id");
    header("Location: patient.php");
    exit();
}

# EDIT FETCH
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $edit_query = mysqli_query($conn,"SELECT * FROM patients WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($edit_query);
}

# ADD
if(isset($_POST['add_patient'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $disease = $_POST['disease'];
    $contact = $_POST['contact'];

    mysqli_query($conn,"INSERT INTO patients (name,age,disease,contact)
        VALUES ('$name','$age','$disease','$contact')");

    header("Location: patient.php");
    exit();
}

# UPDATE
if(isset($_POST['update_patient'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $disease = $_POST['disease'];
    $contact = $_POST['contact'];

    mysqli_query($conn,"UPDATE patients SET
        name='$name',
        age='$age',
        disease='$disease',
        contact='$contact'
        WHERE id=$id");

    header("Location: patient.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Management | Hospital System</title>

    <link rel="stylesheet" href="assets/pages/js/css/patient.css">
</head>
<body>

    <!-- Header -->
    <header>
        <h1>Patient Management</h1>
        <button onclick="history.back()">Back</button>
    </header>

    <!-- Form Section -->
    <div class="form-container">
        <h2><?php echo isset($edit_data) ? 'Edit Patient' : 'Add Patient'; ?></h2>
       <form method="POST">

                <input type="text" name="name"
                placeholder="Patient Name"
                value="<?php echo isset($edit_data) ? $edit_data['name'] : ''; ?>" required>

                <input type="number" name="age"
                placeholder="Age"
                value="<?php echo isset($edit_data) ? $edit_data['age'] : ''; ?>" required>

                <input type="text" name="disease"
                placeholder="Disease"
                value="<?php echo isset($edit_data) ? $edit_data['disease'] : ''; ?>" required>

                <input type="text" name="contact"
                placeholder="Contact Number"
                value="<?php echo isset($edit_data) ? $edit_data['contact'] : ''; ?>" required>


                <br><br>

                <?php if(isset($edit_data)){ ?>
                    <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                    <button type="submit" name="update_patient">Update Patient</button>
                    <?php } else { ?>
                         <button type="submit" name="add_patient">Add Patient</button>
                    <?php } ?>

      </form>
    </div>

    <!-- Table Section -->
    <div class="table-container">
        <h2>Patient List</h2>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Disease</th>
                    <th>Contact</th>
                    <th>Actions</th>

                </tr>
            </thead>

            
             <tbody>
             <?php
                    $result = mysqli_query($conn,"SELECT * FROM patients");

                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr>
                            <td>".$row['name']."</td>
                            <td>".$row['age']."</td>
                            <td>".$row['disease']."</td>
                            <td>".$row['contact']."</td>
                            <td>
                                <a href='patient.php?edit=".$row['id']."' class='edit-btn'>Edit</a>
                                <a href='patient.php?delete=".$row['id']."' 
                                  onclick=\"return confirm('Are you sure?')\" 
                                  class='delete-btn'>Delete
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
