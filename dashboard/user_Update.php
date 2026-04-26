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
                        <a href="#"><i class="fa fa-table "></i>User</a>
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
                     <h2 class="text-center" style="font-family:Georgia, 'Times New Roman', Times, serif; text-shadow: 0 0 10px rgb(82, 81, 81); text-decoration: underline;" ><b>Update User's</b></h2>   
   
                    </div>
                </div>              
                 <!-- /. ROW  -->
                  <hr />

              <!-- ////////////UPDATE Users FORM Start -->
  <?php 
include('connect.php');

$id = $_GET['id'];
$query = "SELECT * FROM users WHERE u_id = $id";
$run = mysqli_query($a , $query);
$data = mysqli_fetch_array($run);

if(isset($_POST['submit'])){
    $user_Role = $_POST['u_role'];
    $user_Name = $_POST['u_name'];
    $user_Email = $_POST['u_email'];
    $user_Password = $_POST['u_password'];
    $user_Address = $_POST['u_address'];

    $query1 = "UPDATE `users` SET `u_Name`='$user_Name',`u_Email`='$user_Email',`u_Password`='$user_Password',`u_Address`='$user_Address',`u_Role`='$user_Role' WHERE u_id = $id;";
    $runn1 = mysqli_query($a, $query1);
    if($runn1){
        echo "<script>
        alert('User Data Update Successfully');
        location.href = 'user.php';
        </script>";
    }else{
        echo "<script>
        alert('Your Data is Incorrect');
        </script>";
    };

};
?>
                  <!-- ////////////UPDATE Users FORM End -->


                 

        <!-- Content area start -->

                    <form class="form" method="Post">

                      <label for="">User Role :</label>
                        <input type="text" class="form-control" name="u_role" placeholder="Enter UserRole..." required><br>

                      <!-- <label for="">User Role :</label>
                        <select name="u_role" class="form-control" id="" required>
                            <option value=""></option>
                            <option value="">Admin</option>
                            <option value="">Employee</option>
                            <option value="">User</option>
                        </select><br> -->

                        <label for="">Update User Name :</label>
                        <input type="text" class="form-control" name="u_name" placeholder="Enter UserName..." required><br>

                        <label for="">Update User Email :</label>
                        <input type="email" class="form-control" name="u_email" placeholder="Enter UserEmail..." required><br>

                        <label for="">Update User Password :</label>
                        <input type="password" class="form-control" name="u_password" placeholder="Enter UserPassword..." required><br>

                        <label for="">Update User Address :</label>
                        <input type="text" class="form-control" name="u_address" placeholder="Enter UserAddress..." required><br>
                        <br>

                        <input type="submit" name="submit" value="Update" style="border-radius: 10px;" class="btn btn-primary">
                        <a href="user.php" class="btn btn-danger" style="border-radius: 10px;" onclick= "return confirm('Return To Users Form?')">Go Back</a>
                        <br>
                        <br>

                    </form>
                    <br><hr><hr><br>

        <!-- Content area end -->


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