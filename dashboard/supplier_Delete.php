<?php
include('connect.php');

$id = $_GET['id'];

// echo $id;

$query = "DELETE FROM `supplier` WHERE sup_id = $id";

$runn = mysqli_query($a , $query);

if($runn){

    echo "
    <script>
        alert('Supplier Data Deleted successfully');
        location.href = 'supplier.php';
    </script>
    ";
};
?>