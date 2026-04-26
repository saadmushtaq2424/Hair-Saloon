<?php
include('connect.php');

if(isset($_POST['submit'])){

    $uname = $_POST['username'];
    $uemail = $_POST['uemail'];
    $upassword = $_POST['upassword'];
    $uaddress = $_POST['uaddress'];
    $uRole = 'Customer';

    $query = "INSERT INTO `users`(`u_Name`, `u_Email`, `u_Password`, `u_Address`, `u_Role`) VALUES ('$uname','$uemail','$upassword','$uaddress','$uRole');";

    $run = mysqli_query($a , $query);

    if($run){
        echo "<script>alert('SignUp Successfully')</script>";

        header('location:signin.php');
    }

}



?>



<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>

    <div class="col-4 m-auto">
        <h1 class="text-center">Sign up</h1>

        <form method="POST">
        <!-- <label for="">Role :</label>
        <input type="text" name="urole" class="form-control" placeholder="Enter Your Role..." required><br> -->

        <label for="">Name :</label>
        <input type="text" name="username" class="form-control" placeholder="Enter Your UserName..." required><br>

            <label for="">Email :</label>
            <input type="email" name="uemail" class="form-control" placeholder="Enter Your Email..." required><br>

            <label for="">Password :</label>
            <input type="password" name="upassword" class="form-control" placeholder="Enter Your Password..." required><br>

            <label for="">Address :</label>
            <input type="text" name="uaddress" class="form-control" placeholder="Enter Your Address..." required><br>

            
                <input type="submit"  name="submit" class="btn btn-info" value="Sign Up">
                <a href="signin.php" class="btn btn-warning">Go to Sign in</a>


        </form>
    </div>


  
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>