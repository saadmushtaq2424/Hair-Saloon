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
<style>
    #logt{
        background-color:rgb(127, 99, 204);
         color:white;
          font-size:17px;
    }
    #logt:hover{
        background-color: Red;
    }
</style>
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

                    <li>
            <a href="logout.php" onclick="return confirm('Are you sure you want to Logout this Account')" style="" class="btn btn-secondary" id="logt">Logout</a>
                    </li>
                
                </ul>

            </div>

        </nav>
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper" >
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                     <h2 class="text-center" style="font-family:Georgia, 'Times New Roman', Times, serif; text-shadow: 0 0 10px rgb(82, 81, 81); text-decoration: underline;" ><b>User's</b></h2>   
   
                    </div>
                </div>              
                 <!-- /. ROW  -->
                  <hr />

                   <!-- PHP Form Submit Work Start -->
                   <?php
                    include('connect.php');

                    if(isset($_POST['submit'])){
                        $user_Name = $_POST['u_name'];
                        $user_Email = $_POST['u_email'];
                        $user_Password = $_POST['u_password'];
                        $user_Address = $_POST['u_address'];
                        $user_Role = $_POST['u_role'];
                        // $user_Role = "Admin";

                        $query = "INSERT INTO users(u_Name, u_Email, u_Password, u_Address, u_Role) VALUES ('$user_Name', '$user_Email', '$user_Password', '$user_Address', '$user_Role');";
                        $runn = mysqli_query($a , $query);

                        if($runn){
                          echo  "<script>alert('Form Submited Successfully')</script>";
                        };
                    };

                
                    ?>
                  <!-- PHP Form Submit Work End -->

        <!-- Content area start -->

                    <form class="form" method="post">

                      <label for="">User Role :</label>
                        <input type="text" class="form-control"  name="u_role" placeholder="Enter UserRole..." required><br>

                        <label for="">User Name :</label>
                        <input type="text" class="form-control"  name="u_name" placeholder="Enter UserName..." required><br>

                        <label for="">User Email :</label>
                        <input type="email" class="form-control" name="u_email" placeholder="Enter UserEmail..." required><br>

                        <label for="">User Password :</label>
                        <input type="password" class="form-control" name="u_password" placeholder="Enter UserPassword..." required><br>

                        <label for="">User Address :</label>
                        <input type="text" class="form-control" name="u_address" placeholder="Enter UserAddress..." required><br>
                        <br>

                        <input type="submit" name="submit" value="Create" style="border-radius: 10px;" class="btn btn-primary">
                        <br>
                        <br>

                    </form>
                    <br><hr><hr><br>

                    <table class="table">

                        <thead>
                            <tr>
                                <th>Sno:</th>
                                <th>Id</th>
                                <th>Role</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Address</th>
                                <th>Action</th>
                              </tr>
                        </thead>


                        <tbody>
                            <?php
                            $query = "SELECT * FROM users";
                            $Sno= 0;
                            // $role = "Admin";
                            $run= mysqli_query($a, $query);
                            while($data = mysqli_fetch_array($run)){
                            ?>

                            <tr>
                            <td><?php echo ++$Sno ?></td>
                            <td><?php echo $data['u_id']?></td>
                            <td><?php echo $data['u_Role']?></td>
                            <td><?php echo $data['u_Name']?></td>
                            <td><?php echo $data['u_Email']?></td>
                            <td><?php echo $data['u_Password']?></td>
                            <td><?php echo $data['u_Address']?></td>
                                <td>
                                <a href="user_Delete.php?id=<?php echo $data['u_id'] ?>" class="btn btn-danger" style="border-radius: 15px;" onclick="return confirm('Are you sure you want to Delete this record?')" >Delete</a>
                                <a href="user_Update.php?id=<?php echo $data['u_id'] ?>" class="btn btn-info"  style="border-radius: 10px;"  onclick="return confirm('Are you sure you want to Update this record?')">Update</a>
                                </td>
                                <?php }; ?>


                            </tr>
                        </tbody>
                    </table>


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