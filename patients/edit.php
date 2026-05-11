<?php

include ("../config/db.php");
include ("../includes/header.php");

$id = $_GET['id'];

$doctorQuery = "SELECT * FROM doctors";
$doctorResult = mysqli_query($conn, $doctorQuery);

$sql = "SELECT * FROM patients WHERE id=$id";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $patient_name = $_POST['patient_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $diagnosis = $_POST['diagnosis'];
    $doctor_id = $_POST['doctor_id'];

    $updateQuery = "UPDATE patients SET

    patient_name='$patient_name',
    email='$email',
    phone='$phone',
    age='$age',
    gender='$gender',
    diagnosis='$diagnosis',
    doctor_id='$doctor_id'

    WHERE id=$id";

    $updateResult = mysqli_query($conn, $updateQuery);

    if($updateResult){

        header("Location: list.php");
    }
}

?>

<h2 class="mb-4">Edit Patient</h2>

<form method="POST">

    <div class="mb-3">
        <label>Patient Name</label>

        <input type="text"
        name="patient_name"
        class="form-control"
        value="<?php echo $row['patient_name']; ?>">
    </div>

    <div class="mb-3">
        <label>Email</label>

        <input type="email"
        name="email"
        class="form-control"
        value="<?php echo $row['email']; ?>">
    </div>

    <div class="mb-3">
        <label>Phone</label>

        <input type="text"
        name="phone"
        class="form-control"
        value="<?php echo $row['phone']; ?>">
    </div>

    <div class="mb-3">
        <label>Age</label>

        <input type="number"
        name="age"
        class="form-control"
        value="<?php echo $row['age']; ?>">
    </div>

    <div class="mb-3">

        <label>Gender</label>

        <select name="gender" class="form-control">

            <option <?php if($row['gender']=="Male") echo "selected"; ?>>
                Male
            </option>

            <option <?php if($row['gender']=="Female") echo "selected"; ?>>
                Female
            </option>

            <option <?php if($row['gender']=="Other") echo "selected"; ?>>
                Other
            </option>

        </select>

    </div>

    <div class="mb-3">

        <label>Diagnosis</label>

        <textarea name="diagnosis" class="form-control"><?php echo $row['diagnosis']; ?></textarea>

    </div>

    <div class="mb-3">

        <label>Doctor</label>

        <select name="doctor_id" class="form-control">

            <?php
            while($doctor = mysqli_fetch_assoc($doctorResult)){
            ?>

            <option value="<?php echo $doctor['id']; ?>"

            <?php
            if($doctor['id'] == $row['doctor_id']){
                echo "selected";
            }
            ?>

            >

            <?php echo $doctor['doctor_name']; ?>

            </option>

            <?php
            }
            ?>

        </select>

    </div>

    <button type="submit" name="update" class="btn btn-success">
        Update Patient
    </button>

</form>

<?php
include ("../includes/footer.php");
?>