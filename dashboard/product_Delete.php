<?php
include('connect.php');

$id = $_GET['id'];
$query="DELETE FROM product WHERE p_id = $id";
$run = mysqli_query($a, $query);

if($run){
    echo "
    <script>
        alert('Product Data Deleted Successfully');
        location.href = 'product.php';
    </script>
    ";
};
?>