<?php 

include "db.php";

$id = $_GET['id'];


if(isset($_POST['submit'])){

	$name = $_POST['name'];
	$email = $_POST['email'];
	$tel = $_POST['telphone'];
	$address = $_POST['address'];

	$sql = "update student set name='$name', email='$email', phone='$tel', address='$address' where id= '$id' ";

	 mysqli_query($conn, $sql);

	header('Location:student.php');
	die();

}

$edit = "select * from student where id='$id'";

$run = mysqli_query($conn, $edit);

if(mysqli_num_rows($run) == 0) {
 	header('Location:student.php');
	die();
 }

$row = mysqli_fetch_assoc($run);

$name = $row['name'];
$email = $row['email'];
$tel = $row['phone'];
$address = $row['address'];


 ?>
	 

	 <!DOCTYPE html>
	 <html>
		 <head>
			 <meta charset="utf-8">
			 <meta http-equiv="X-UA-Compatible" content="IE=edge">
			 <title></title>
			 <link rel="stylesheet" href="style.css">
		 </head>
		 <body>
			 <div id="mainform">
				
				<div id="form">
					<h3>Fill Your Information !</h3>
					<form action="" method="post" accept-charset="utf-8">
					
						<label>Name :</label>
						<input id="name" type="text" name="name" value="<?php echo $name ?>">
						<label>Email :</label>
						<input id="email" type="text" name="email" value="<?php echo $email ?>">
						<label>Phone No :</label>
						<input type="tel" name="telphone" value="<?php echo $tel ?>">
						<label>Message :</label>
						<input id="text" type="text" name="address" value="<?php echo $address ?>">
						<input name="submit" type="submit" value="Submit">
					</form>
				</div>
			</div>
		 </body>
	 </html>