<?php 

include "db.php";


if(isset($_POST['submit'])){

	$name = $_POST['name'];
	$email = $_POST['email'];
	$tel = $_POST['telphone'];
	$address = $_POST['address'];

	$sql = "insert into student(name,email,phone,address) values('$name','$email','$tel','$address')";

	 mysqli_query($conn, $sql);

	header('Location:student.php');
	die();

}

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
						<input id="name" type="text" name="name">
						<label>Email :</label>
						<input id="email" type="text" name="email">
						<label>Phone No :</label>
						<input type="tel" name="telphone">
						<label>Message :</label>
						<input id="text" type="text" name="address">
						<input name="submit" type="submit" value="Submit">
					</form>
				</div>
			</div>
		 </body>
	 </html>