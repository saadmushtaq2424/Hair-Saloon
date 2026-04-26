<?php
include('connect.php');

$id = $_GET['id'];
$query="DELETE FROM `services` WHERE s_id = $id;";
$run = mysqli_query($a, $query);

if($run){
    echo "
    <script>
        alert('Service Data Deleted Successfully');
        location.href = 'services.php';
    </script>
    ";
};
?>