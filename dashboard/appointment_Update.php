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
                        <a href="#"><i class="fa fa-table "></i>Appointments</a>
                    </li>
                
                </ul>

            </div>

        </nav>
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper" >
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                     <h2 class="text-center" style="font-family:Georgia, 'Times New Roman', Times, serif; text-shadow: 0 0 10px rgb(82, 81, 81); text-decoration: underline;" ><b>Update Appointment</b></h2>   
 

                    </div>
                </div>              
                 <!-- /. ROW  -->
                  <hr />
                  <!-- Content area start -->

      <!-- PHP Form Update Work Start -->
      <?php
        include('connect.php');

        $id = $_GET['id'];
$query = "SELECT * FROM appointment WHERE a_id = $id;";
$run = mysqli_query($a , $query);
$data = mysqli_fetch_array($run);

        if(isset($_POST['submit'])){
            $Appoint_Customer_id = $_POST['ac_id'];
            $Appoint_Service_id = $_POST['as_id'];
            $Appoint_Date = $_POST['a_date'];
            $Appoint_Time = $_POST['a_time'];

            $query1 = "UPDATE `appointment` SET`Customer_id`='$Appoint_Customer_id',`Service_id`='$Appoint_Service_id',`a_Date`='$Appoint_Date',`a_Time`='$Appoint_Time' WHERE a_id = $id;";
            $runn1 = mysqli_query($a, $query1);
            if($runn1){
                echo "<script>
                alert('Appointment Data Update Successfully');
                location.href = 'appointment.php';
                </script>";
            }else{
                echo "<script>
                alert('Your Data is Incorrect');
                </script>";
            };
        }; 
                    ?>
                  <!-- PHP Form Update Work End -->

                  
                  <form class="form" method="post">

                  <label for="">Customer Id :</label>
                        <select name="ac_id" class="form-control" id="" required>
                            <option value="">Null</option>
                        <?php 
                   $query1 = "SELECT * FROM users;";
                    $run1 = mysqli_query($a, $query1);
                    while($opt = mysqli_fetch_array($run1)){
                  ?>    
                    <option value="<?php echo $opt['u_id']; ?>"><?php echo $opt['u_id']; ?></option>
            <?php 
            };
            ?>
                        </select>
                      <br> 
                     
<!-- //////////////// -->
                    <!-- //////////// Get DropDown Service Id :/// -->
                      <div>                        
                        <label for="">Service Id :</label>
                        <select name="as_id" class="form-control" id="" required>
                            <option value="">Null</option>
                        <?php 
                   $query1 = "SELECT * FROM services";
                   $run1 = mysqli_query($a, $query1);
                  while($opt = mysqli_fetch_array($run1)){
                  ?>    
                    <option value="<?php echo $opt['s_id']; ?>"><ul><li><?php echo $opt['s_id']; ?></li></ul></option>
            <?php 
             };
            ?>
                        </select>
                      </div> 
                      <br>
                       <!-- /////////////////////// -->

                    <label for="">Update Customer Id :</label>
                    <input type="number" name="ac_id" class="form-control" id="" required><br>

                                           
                    <label for="">Update Service Id :</label>
                    <input type="number" name="as_id" class="form-control" id="" required><br>
                     
                    <label for="">Update Date :</label>
                    <input name="a_date" class="form-control" type="date" required><br>
                    
                    <label for="">Update Time :</label>
                    <input name="a_time" type="time" class="form-control" id="" required><br>    

                    <input type="submit" name="submit" value="Update" class="btn btn-primary" style="border-radius:10px;">
                    <a href="appointment.php" class="btn btn-danger" style="border-radius: 10px;" onclick= "return confirm('Return To Appointment Form?')">Go Back</a>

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