<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Salon Management</title>
	<!-- BOOTSTRAP STYLES-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
     <!-- FONTAWESOME STYLES-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
        <!-- CUSTOM STYLES-->
    <link href="assets/css/custom.css" rel="stylesheet" />
     <!-- GOOGLE FONTS-->
   <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
<div id="wrapper">
         <div class="navbar navbar-inverse navbar-fixed-top">
            <div class="adjust-nav">
                <div class="navbar-header">
                    <!-- <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button> -->
                    <!-- <a class="navbar-brand" href="#"><i class="fa fa-square-o "></i>&nbsp;TWO PAGE</a> -->
                    <div class="" style="display: flex; align-items: center;">
                    <a href="index.php"><img src="find_user.png" style="background-color: rgba(69, 11, 230, 0.616); border-radius: 50%;" width="50px" height="45px" alt=""></a>
                    <a class="navbar-brand" style="font-family:serif;" href="index.php">Salon Management</a>
                    </div>

                    </div>
                <!-- <div class="navbar-collapse collapse">
                    <ul class="nav navbar-nav navbar-right">
                        <li><a href="#">See Website</a></li>
                        <li><a href="#">Open Ticket</a></li>
                        <li><a href="#">Report Bug</a></li>
                    </ul>
                </div> -->

            </div>
        </div>
        <!-- /. NAV TOP  -->
        <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
                    <li class="text-center user-image-back">
                        <img src="assets/img/find_user.png" class="img-responsive" />
                     
                    </li>


                    <li>
                        <a href="index.php"><i class="fa fa-desktop "></i>Dashboard</a>
                    </li>
                    <li>
                        <a href="#"><i class="fa fa-edit "></i>Inventory<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="supplier.php">Supplier</a>
                            </li>
                            <li>
                                <a href="pro_category.php">Category</a>
                            </li>
                            <li>
                                <a href="product.php">Product</a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <a href="user.php"><i class="fa fa-table "></i>User</a>
                    </li>


                    
                    <li>
                        <a href="serv-category.php"><i class="fa fa-table "></i>Service Category</a>
                    </li>
                
                    
                    <li>
                        <a href="services.php"><i class="fa fa-table "></i>Services</a>
                    </li>


                    <li>
                        <a href="staff.php"><i class="fa fa-table "></i>Staff</a>
                    </li>


                    
                    <li>
                        <a href="appointment.php"><i class="fa fa-table "></i>Appointments</a>
                    </li>
                
                </ul>

            </div>

        </nav>
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper" >
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                     <h2 class="text-center" style="font-family:Georgia, 'Times New Roman', Times, serif; text-shadow: 0 0 10px rgb(82, 81, 81); text-decoration: underline;" ><b>Update Supplier</b></h2>   

                     <!-- <h4>test</h4> -->
                    </div>
                </div>              
                 <!-- /. ROW  -->
                  <hr><hr>
                  <!-- ////////////UPDATE SUPPLIER FORM Start -->
                  <?php 
include('connect.php');

$id = $_GET['id'];
$query = "SELECT * FROM supplier WHERE sup_id = $id";
$run = mysqli_query($a , $query);
$data = mysqli_fetch_array($run);

if(isset($_POST['submit'])){
    $sup_Name = $_POST['sup_name'];
    $sup_Email = $_POST['sup_email'];
    $sup_Address = $_POST['sup_contact'];
    $sup_Contact = $_POST['sup_address'];
    $sup_CName = $_POST['sup_ComName'];

    $query1 = "UPDATE `supplier` SET `sup_Name`= '$sup_Name',`sup_Email`='$sup_Email',`sup_Contact`='$sup_Contact',`sup_Address`='$sup_Address',`sup_Company_Name`='$sup_CName' WHERE sup_id = $id;";
    $runn1 = mysqli_query($a, $query1);
    if($runn1){
        echo "<script>
        alert('Supplier Data Update Successfully');
        location.href = 'supplier.php';
        </script>";
    }else{
        echo "<script>
        alert('Your Data is Incorrect');
        location.href = 'supplier.php';
        </script>";
    };

};
?>
                  <!-- ////////////UPDATE SUPPLIER FORM End -->
        <!-- Content area start -->

                    <form class="form" method="post">

                        <label for="">Update Supplier Name :</label>
                        <input type="text" class="form-control" name="sup_name" placeholder="Enter supplier name..." required>

                        <br>


                        <label for="">Update Supplier Email :</label>
                        <input type="email" class="form-control" name="sup_email" placeholder="Enter supplier email..." required>

                        <br>


                        <label for="">Update Supplier Contact :</label>
                        <input type="number" class="form-control" name="sup_contact" placeholder="Enter supplier contact..." required>

                        <br>


                        <label for="">Update Supplier Address :</label>
                        <input type="text" class="form-control" name="sup_address" placeholder="Enter supplier address..." required>

                        <br>


                        <label for="">Update Company Name :</label>
                        <input type="text" class="form-control" name="sup_ComName" placeholder="Enter supplier company name..." required>

                        <br>


                        <input type="submit" name="submit" value="Update" style="border-radius: 10px;" class="btn btn-primary">
                        <a href="supplier.php" class="btn btn-danger" style="border-radius: 10px;" onclick= "return confirm('Return To Supplier Form?')">Go Back</a>
                        <br>
                        <br>

                    </form>
                    <br><hr><hr><br>
                 <!-- /. ROW  -->           
    </div>
             <!-- /. PAGE INNER  -->
            </div>
         <!-- /. PAGE WRAPPER  -->
        </div>
     <!-- /. WRAPPER  -->
    <!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME-->
    <!-- JQUERY SCRIPTS -->
    <script src="assets/js/jquery-1.10.2.js"></script>
      <!-- BOOTSTRAP SCRIPTS -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- METISMENU SCRIPTS -->
    <script src="assets/js/jquery.metisMenu.js"></script>
      <!-- CUSTOM SCRIPTS -->
    <script src="assets/js/custom.js"></script>
    
   
</body>
</html>