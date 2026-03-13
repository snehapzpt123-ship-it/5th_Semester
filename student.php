<?php 


include "db.php";

$student = "select * from student";

$student_qry = mysqli_query($conn, $student);




function validate_number($phone_number){
if(preg_match('/^[0-9]{10}+$/', $phone_number)) {
    // the format /^[0-9]{11}+$/ will check for phone number with 10 digits and only numbers
   return $phone_number;
}   else{
    echo "Enter Phone Number with correct format <br>";
    }
}


 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Student Details</title>
	<link rel="stylesheet" href="">
</head>
<body>

<div class="container">
	<div class="inner">
		<h1 align="center">Student Details</h1>
		<h1 align="center"><a href="index.php">Add Details</a></h1>
		<table border="1"  style=" margin:auto; margin-top: 40px; background: #f8f8f8">
			
			<thead>
				<tr>
					<th>ID</th>
					<th>Name</th>
					<th>Email</th>
					<th>Phone</th>
					<th>Message</th>
					<th>Action</th>

				</tr>
			</thead>
			<tbody>

			<?php 
			

				while ($row = mysqli_fetch_assoc($student_qry)) { ?>

				<tr>
					<td><?php echo $row['id']; ?></td>
					<td><?php echo $row['name']; ?></td>
					<td><a href="mailto:<?php echo $row['email']; ?>"><?php echo $row['email']; ?></a></td>
					<td><?php echo $row['phone']; ?></td>
					<td><?php echo $row['address']; ?></td>
					<td>
						<a href="edit.php?id=<?php echo $row['id'] ?>">Edit</a>&nbsp;
						<a href="delete.php?id=<?php echo $row['id'] ?>">Delete</a>

					</td>

				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
</div>
	
</body>
</html>