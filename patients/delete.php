<?php

include ("../config/db.php");

$id = $_GET['id'];

$sql = "DELETE FROM patients WHERE id=$id";

$result = mysqli_query($conn, $sql);

header("Location: list.php");

?>