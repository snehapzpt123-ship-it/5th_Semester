<?php 
session_start();

if( $_SESSION['username']==''){
    header('Location:login.php');
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h2>Dashboard</h2>
   Welcome <?php echo $_SESSION['username']; ?>

   <a href="logout.php">Logout</a>
</body>
</html>