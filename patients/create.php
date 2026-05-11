<?php

include ("../config/db.php");
include ("../includes/header.php");

$doc_details = "SELECT * FROM doctors";
$doc_output = mysqli_query($conn, $doc_details);

if(isset($_POST['submit'])) 
    {

    $patient_name = $_POST['patient_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $diagnosis = $_POST['diagnosis'];
    $doctor_id = $_POST['doctor_id'];

    // validation

    $checkEmail = "SELECT * FROM patients WHERE email='$email'";
    $email_output = mysqli_query($conn, $checkEmail);

    if(mysqli_num_rows($email_output) > 0){

        echo "<div class='alert alert-danger'>Email already exists</div>";

    } else {
    $sql = "INSERT INTO patients 
    (patient_name, email, phone, age, gender, diagnosis, doctor_id)
    
    VALUES
    
    ('$patient_name', '$email', '$phone', '$age', '$gender', '$diagnosis', '$doctor_id')";

    $res = mysqli_query($conn, $sql);

    if($res) {
        echo "<div class='alert alert-success'>Patient Added..!!</div>";
    }
}
    }
    
?>
<h2>Add Patient</h2>

<form method="POST">

    <div class="mb-3">
        <label>Patient Name</label>
        <input type="text" name="patient_name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <!-- // validation -->
     
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" pattern="[0-9]{10}" required>
    </div>

    <div class="mb-3">
        <label>Age</label>
        <input type="number" name="age" class="form-control">
    </div>

    <div class="mb-3">
        <label>Gender</label>

        <select name="gender" class="form-control">
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Diagnosis</label>
        <textarea name="diagnosis" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Doctor</label>

        <select name="doctor_id" class="form-control" required>

            <option value="">Select Doctor</option>

            <?php

            // Creates dynamic dropdown options
            
            while($doctor = mysqli_fetch_assoc($doc_output)){
            ?>

            <option value="<?php echo $doctor['id']; ?>">
                <?php echo $doctor['doctor_name']; ?>
            </option>

            <?php
            }
            ?>

        </select>
    </div>

    <button type="submit" name="submit" class="btn btn-primary">
        Add Patient
    </button>

     <a href="list.php" class="btn btn-secondary">
        View Patients
    </a>

</form>

<?php
include ("../includes/footer.php");
?>