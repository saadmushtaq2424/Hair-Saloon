<?php

session_start();
include('connect.php');

if(isset($_SESSION['db_id'])){

    $id = $_SESSION['db_id'];
    $query = "select * from users where u_id = $id";

    $run = mysqli_query($a , $query);

    $data =  mysqli_fetch_array($run);

    $username = $data['u_Name'];

}
else{
    header('location:signin.php');
}

?>