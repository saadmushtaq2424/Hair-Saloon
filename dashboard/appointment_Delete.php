
<?php
include('connect.php');

$id = $_GET['id'];
$query="DELETE FROM appointment WHERE a_id = $id";
$run = mysqli_query($a, $query);

if($run){
    echo "
    <script>
        alert('Appointment Data Deleted Successfully');
        location.href = 'appointment.php';
    </script>
    ";
};
?>
