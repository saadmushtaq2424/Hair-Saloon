<?php
include('connect.php');
session_start();


if(isset($_POST['submit'])){

    $u_Email = $_POST['uemail'];
    $u_Password = $_POST['upassword'];

    $query = "SELECT * FROM users WHERE u_Password = '$u_Password' AND (u_Name = '$u_Email' OR u_Email = '$u_Email')";

    $runn = mysqli_query($a , $query);

    if(mysqli_num_rows($runn) > 0){

        $data = mysqli_fetch_array($runn);

        // print_r($data);

        $_SESSION['db_id'] = $data['u_id'];
        header('location:index.php');
    }
    else{
        echo  "<script>
        alert('Incorrect email or password...');
        </script>
        ";
    }
};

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
        <h1 class="text-center">Sign in</h1>

        <form method="POST">

        <label for="">Name :</label>

            <label for="">Email :</label>
            <input type="text" name="uemail" class="form-control" placeholder="Enter Your Email..." required><br>

            <label for="">Password :</label>
            <input type="password" name="upassword" class="form-control" placeholder="Enter Your Password..." required><br>


            
                <input type="submit" name="submit" class="btn btn-info" onclick="return('Signin Successfully')" value="Sign in">
                <a href="signup.php" class="btn btn-warning" onclick="return confirm('Are You sure you want to Create Account?')">Go to Sign up</a>


        </form>
    </div>


  
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>