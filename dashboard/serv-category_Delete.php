<?php
include('connect.php');

$id = $_GET['id'];
$query="DELETE FROM service_category WHERE sc_id = $id";
$run = mysqli_query($a, $query);

if($run){
    echo "
    <script>
        alert('Service Category Deleted Successfully');
        location.href = 'serv-category.php';
    </script>
    ";
}
?>