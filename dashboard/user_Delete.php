<?php
include('connect.php');

$id = $_GET['id'];

// echo $id;

$query = "DELETE FROM users WHERE u_id = $id;";
$runn = mysqli_query($a , $query);

if($runn){

    echo "
    <script>
        alert('User Data Deleted Successfully');
        location.href = 'user.php';
    </script>
    ";
};
?>