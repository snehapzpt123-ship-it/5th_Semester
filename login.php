<?php

include "db.php" ;

session_start();

if(isset($_POST['login'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $query =" select * from student where name='$name' and email='$email'";

    $result=mysqli_query($conn,$query);
    if(mysqli_num_rows($result)==1){
        $_SESSION['username']=$name;
       header('Location:profile.php');
    }
    else{
        echo "Login failed";
    }
}




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>User Login</h2>
    <table>
        <form action="" method="post">
        <tr>
            <td>Username</td>
            <td><input type="text" name="name" id="name"></td>
        </tr>
         <tr>
            <td>Email</td>
            <td><input type="email" name="email" id="email"></td>
        </tr>
        <tr>

         <td>   <input type="submit" name="login" value="Login"></td>
        </tr>
        </form>
    </table>
</body>
</html>