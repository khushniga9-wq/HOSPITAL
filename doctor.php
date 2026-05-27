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
    mysqli_query($conn,"DELETE FROM doctors WHERE id=$id");
    header("Location: doctor.php");
    exit();
}

# EDIT FETCH
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $edit_query = mysqli_query($conn,"SELECT * FROM doctors WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($edit_query);
}

# ADD DOCTOR
if(isset($_POST['add_doctor'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $specialization = $_POST['specialization'];

    mysqli_query($conn,"INSERT INTO doctors (name,email,phone,specialization)
        VALUES ('$name','$email','$phone','$specialization')");

    header("Location: doctor.php");
    exit();
}

# UPDATE DOCTOR
if(isset($_POST['update_doctor'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $specialization = $_POST['specialization'];

    mysqli_query($conn,"UPDATE doctors SET
        name='$name',
        email='$email',
        phone='$phone',
        specialization='$specialization'
        WHERE id=$id");

    header("Location: doctor.php");
    exit();
}
?>


<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Doctor Management | Hospital System</title> 
 
    <link rel="stylesheet" href="assets/pages/js/css/doctor.css"> 
</head> 
<body> 
 
    <!-- Header --> 
    <header> 
        <h1>Doctor Management</h1> 
        <button onclick="location.href='dashboard.php'">Back</button> 
    </header> 
 
    <!-- Form Section --> 
    <div class="form-container"> 
        <h2><?php echo isset($edit_data) ? 'Edit Doctor' : 'Add Doctor'; ?></h2>
        <form method="POST">

                        <input type="text" name="name"
                        placeholder="Doctor Name"
                        value="<?php echo isset($edit_data) ? $edit_data['name'] : ''; ?>" required>

                        <input type="email" name="email"
                        placeholder="Email"
                        value="<?php echo isset($edit_data) ? $edit_data['email'] : ''; ?>" required>

                        <input type="text" name="phone"
                        placeholder="Phone"
                        value="<?php echo isset($edit_data) ? $edit_data['phone'] : ''; ?>" required>

                        <input type="text" name="specialization"
                        placeholder="Specialization"
                        value="<?php echo isset($edit_data) ? $edit_data['specialization'] : ''; ?>" required>
                        

                        <br><br>

                        <?php if(isset($edit_data)){ ?>
                                  <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                                  <button type="submit" name="update_doctor">Update Doctor</button>
                                    <?php } else { ?>
                                                <button type="submit" name="add_doctor">Add Doctor</button>
                                    <?php } ?>

        </form>
    </div> 
 
    <!-- Table Section --> 
    <div class="table-container"> 
    <h2>Doctor List</h2> 

    <table> 
        <thead> 
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Specialization</th>
                <th>Actions</th>
                
            </tr> 
        </thead> 

        <tbody>
        <?php
        $result = mysqli_query($conn,"SELECT * FROM doctors");

       while($row = mysqli_fetch_assoc($result)){
     echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['name']."</td>
            <td>".$row['email']."</td>
            <td>".$row['phone']."</td>
            <td>".$row['specialization']."</td>
            <td>
                <a href='doctor.php?edit=".$row['id']."' class='edit-btn'>Edit</a>
                <a href='doctor.php?delete=".$row['id']."' 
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