<?php 

include 'db.php';

$id = $_GET['id'];

if ($id == '') {
	header('Location:student.php');
	die();
}

$sql = "delete from student where id= '$id'";

mysqli_query($conn, $sql);

header('Location:student.php');
die();


 ?>





