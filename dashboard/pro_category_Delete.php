<?php
include('connect.php');

$id = $_GET['id'];
$query="DELETE FROM p_category WHERE c_id = $id";
$run = mysqli_query($a, $query);

if($run){
    echo "
    <script>
        alert('Product Category Data Deleted Successfully');
        location.href = 'pro_category.php';
    </script>
    ";
};
?>