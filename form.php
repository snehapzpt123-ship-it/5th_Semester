<?php 

$name = $email = $city = $gender = $educationstr = '';
$education = array();

$genderMale = $genderFemale = '';

if (isset($_POST['submit'])) {
	// echo '<pre>';
	// print_r($_POST);

	$name = $_POST['name'];
	$email = $_POST['email'];
	$city = $_POST['city'];

	//Gender
	if (isset($_POST['gender'])) {
		
		$gender = $_POST['gender'];
		
		if ($gender =='Male') {
			$genderMale = " checked='checked' ";
		}
		if ($gender =='Female') {
			$genderFemale = " checked='checked' ";
		}
		
	}
	//Education
	if (isset($_POST['education'])) {
		
		$education = $_POST['education'];
		$educationstr = implode(",", $education);
		
	}

}




 ?>




<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Form Handling</title>
	<link rel="stylesheet" href="">
</head>
<body>

<div class="container" style="width:1000px; margin: auto;">
	<h1 style ="text-align:center">Form Handling</h1>

	<div class="left-section" style="float: left; background: #eeeeee; padding: 10px; ">
		<form action="" method="post">
			<label for="">Name</label>
			<input type="text" name="name" value="<?php echo $name; ?>"><br><br>
			<label for="">Email</label>
			<input type="email" name="email" value="<?php echo $email; ?>"><br><br>
			<label for="">city</label>
			<?php 

				$cityArr = array('Kathmandu','Birgunj','Bhaktapur','Banepa','Lalitpur');

			 ?>
				<select name="city">
					<?php 
						foreach($cityArr as $list) {
							if ($city == $list) {
								echo "<option selected>". $list . "<option>";
							}else{
								echo "<option>". $list . "<option>";
							}
							
							
						}
					 ?>
				</select>
			<br><br>
			<label for="">Select Gender</label>
			Male
			<input type="radio" name="gender" value="Male" <?php echo $genderMale; ?> > 
			Female
			<input type="radio" name="gender" value="Female" <?php echo $genderFemale; ?> >
			<br>

			<label>Education -:</label>
			<?php 

			$educationArr = array('CSE','EEE','MSE');

			foreach ($educationArr as $list) {

				if (in_array($list, $education)) {

					echo "$list <input type='checkbox' name='education[]' value='$list' checked='checked'>";
				}
				else{
					echo "$list <input type='checkbox' name='education[]' value='$list'>";
				}
			}


			 ?>
		
			<br><br>
			<input type="submit" name="submit" value="submit">

		</form>
	</div>
	<div class="right-section" style="float: right; background: #eeeeee; padding: 20px;">
		<?php 

			echo "<h2> $name <h2>";
			echo "<h2> $email <h2>";
			echo "<h2> $city <h2>";
			echo "<h2> $gender <h2>";
			echo "<h2> $educationstr <h2>";


		 ?>
	</div>
</div>
	
</body>
</html>