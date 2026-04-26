<?php
include('connect.php');

$id = $_GET['id'];
$query="DELETE FROM `staff` WHERE st_id = $id";
$run = mysqli_query($a, $query);

if($run){
    echo "
    <script>
        alert('Staff Data Deleted Successfully');
        location.href = 'staff.php';
    </script>
    ";
};
?>