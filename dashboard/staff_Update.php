<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Free Bootstrap Admin Template : Two Page</title>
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
                        <a href="#"><i class="fa fa-table "></i>Staff</a>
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
                     <h2 class="text-center" style="font-family:Georgia, 'Times New Roman', Times, serif; text-shadow: 0 0 10px rgb(82, 81, 81); text-decoration: underline;" ><b>Update Staff</b></h2>   
 

                    </div>
                </div>              
                 <!-- /. ROW  -->
                  <hr />

                  <!-- PHP Form Update Work Start -->
                  <?php
                      include('connect.php');
                      $id = $_GET['id'];
                      $query = "SELECT * FROM staff WHERE st_id = $id";
                      $run = mysqli_query($a , $query);
                      $data = mysqli_fetch_array($run);
                      
                      if(isset($_POST['submit'])){
                        $stff_Category = $_POST['st_category'];
                        $stff_Name = $_POST['st_name'];
                        $stff_Email = $_POST['st_email'];
                        $stff_password = $_POST['st_password'];
                        $stff_contact = $_POST['st_contact'];
                        $stff_address =  $_POST['st_address'];
                        $stff_time =  $_POST['st_time'];
                                              
                        $query1 = "UPDATE `staff` SET `st_Name`='$stff_Name',`st_Email`='$stff_Email',`st_Password`='$stff_password',`st_Contact`='$stff_contact',`st_Address`='$stff_address',`st_Timing`='$stff_time',`st_Category`='$stff_Category' WHERE st_id = $id;";
                          $runn1 = mysqli_query($a, $query1);
                          if($runn1){
                              echo "<script>
                              alert('Staff Data Update Successfully');
                              location.href = 'staff.php';
                              </script>";
                          }else{
                              echo "<script>
                              alert('Your Data is Incorrect');
                              </script>";
                          };
                      };
                    ?>
                  <!-- PHP Form Update Work End -->

                  <!-- Content area start -->
                  
                  <form class="form" method="post">

                           <!-- //////////// Get DropDown Update STAFF CATEGORY/// -->
                      <div>                        
                        <label for="">Update staff category :</label>
                        <select name="st_category" class="form-control" id="" required>
                            <option value="">Null</option>
                        <?php 
                  $query1 = "SELECT * FROM service_category";
                  $run1 = mysqli_query($a, $query1);
                  while($opt = mysqli_fetch_array($run1)){
                  ?>    
                    <option value="<?php echo $opt['sc_id']; ?>"><ul><li><?php echo $opt['sc_id']; ?></li></ul></option>
            <?php 
            };
            ?>
                        </select>
                      </div> 
                      <br>
                       <!-- /////////////////////// -->

                        <!-- <label for="">Update Staff Category :</label>
                        <input type="number" class="form-control" name="st_category" placeholder="Staff Category..." id="" required><br> -->

                        <label for="">Update Staff Name :</label>
                        <input type="text" class="form-control" name="st_name" placeholder="Staff Name..." id="" required><br>
                        
                        <label for="">Update Staff Email :</label>
                        <input type="email" class="form-control" placeholder="Staff Email..." name="st_email" id="" required><br>

                        <label for="">Update Staff Password :</label>
                        <input type="password" class="form-control" placeholder="Staff Password..." name="st_password" id="" required><br>

                        <label for="">Update Staff Contact :</label>
                        <input type="number" class="form-control" placeholder="Staff Contact..." name="st_contact" id="" required><br>

                        <label for="">Update Staff Address :</label>
                        <input type="text" class="form-control" placeholder="Staff Address..." name="st_address" id="" required><br>

                        <label for="">Update Staff Timing :</label>
                        <input type="time" class="form-control" placeholder="Staff Timing..." name="st_time" id="" required><br>

                        <input type="submit" name="submit" value="Update" class="btn btn-primary" style="border-radius:10px;">
                        <a href="staff.php" class="btn btn-danger" style="border-radius: 10px;" onclick= "return confirm('Return To Staff Form?')">Go Back</a>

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