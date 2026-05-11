<?php

include ("../config/db.php");  // db connection
include ("../includes/header.php"); // html

// pagination logic

$limit = 5;

// ternary operator => condition ? true : false

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$start = ($page - 1) * $limit;

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}

$order = "patient_name ASC";

if(isset($_GET['sort'])){

    if($_GET['sort'] == "age_asc"){
        $order = "age ASC";
    }

    elseif($_GET['sort'] == "age_desc"){
        $order = "age DESC";
    }

    elseif($_GET['sort'] == "name_desc"){
        $order = "patient_name DESC";
    }
    elseif($_GET['sort'] == "name_asc"){
        $order = "patient_name ASC";
    }
}

$sql = "SELECT patients.*, doctors.doctor_name

FROM patients

LEFT JOIN doctors
ON patients.doctor_id = doctors.id

WHERE patient_name LIKE '%$search%'
OR diagnosis LIKE '%$search%'

ORDER BY $order

LIMIT $start, $limit";

$res = mysqli_query($conn, $sql);

$count_query = "SELECT * FROM patients";

$count_result = mysqli_query($conn, $count_query);

$totalRows = mysqli_num_rows($count_result);

$totalPages = ceil($totalRows / $limit);

?>
<h2 class="mb-4">Patients List</h2>

<div class="mb-3">
    <a href="create.php" class="btn btn-primary">
        Add New Patient
    </a>
</div>

<form method="GET" class="row mb-4">

    <div class="col-md-4">
        <input type="text" name="search" class="form-control"
        placeholder="Search by name or diagnosis"
        value="<?php echo $search; ?>">
    </div>

    <div class="col-md-4">

        <select name="sort" class="form-control">

            <option value="">Sort</option>

            <option value="age_asc">Age Asc</option>

            <option value="age_desc">Age Desc</option>

            <option value="name_desc">Name Desc</option>
            <option value="name_asc">Name Asc</option>

        </select>

    </div>

    <div class="col-md-2">
        <button type="submit" class="btn btn-success">
            Search
        </button>
    </div>

</form>

<table class="table table-bordered table-striped">

<tr>

    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Age</th>
    <th>Gender</th>
    <th>Diagnosis</th>
    <th>Doctor</th>
    <th>Actions</th>

</tr>

<?php
while($row = mysqli_fetch_assoc($res)){
?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['patient_name']; ?></td>

    <td><?php echo $row['email']; ?></td>

    <td><?php echo $row['phone']; ?></td>

    <td><?php echo $row['age']; ?></td>

    <td><?php echo $row['gender']; ?></td>

    <td><?php echo $row['diagnosis']; ?></td>

    <td><?php echo $row['doctor_name']; ?></td>

    <td>

        <a href="edit.php?id=<?php echo $row['id']; ?>"
        class="btn btn-warning btn-sm">
            Edit
        </a>

        <a href="delete.php?id=<?php echo $row['id']; ?>"
        class="btn btn-danger btn-sm"
        onclick="return confirm('Are you sure?')">
            Delete
        </a>

    </td>

</tr>

<?php
}
?>

</table>

<nav>

  <ul class="pagination">

    <?php
       for($i = 1; $i <= $totalPages; $i++){
    ?>

    <li class="page-item">

        <a class="page-link"
               href="?page=<?php echo $i; ?>">

         <?php echo $i; ?>

        </a>

    </li>

    <?php
       }
    ?>

  </ul>

</nav>

<?php
include("../includes/footer.php");
?>
