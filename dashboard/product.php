<?php
include('session.php');
?>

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
                                <a href="#">Product</a>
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
                     <h2 class="text-center" style="font-family:Georgia, 'Times New Roman', Times, serif; text-shadow: 0 0 10px rgb(82, 81, 81); text-decoration: underline;" ><b>Products</b></h2>   
 

                    </div>
                </div>              
                 <!-- /. ROW  -->
                  <hr />
                   <!-- PHP Form Submit Work Start -->
                   <?php
                    include('connect.php');

                    if(isset($_POST['submit'])){
                        $Pr_Name = $_POST['pro_name'];
                        $Pr_Price = $_POST['pro_price'];
                        $Pr_Quantity = $_POST['pro_quantity'];
                        $Pr_Category = $_POST['pro_category'];
                        $Pr_Supplier = $_POST['pro_supplier'];

                        $img_name = $_FILES['pro_image']['name'];
                        $img_path = $_FILES['pro_image']['tmp_name'];
                        move_uploaded_file($img_path , "uploads/".$img_name);

                     
    // $query = "INSERT INTO product(p_Name, p_Price, p_Quantity, p_image, p_Category, p_Supplier) VALUES  ('$Pr_Name', $Pr_Price, $Pr_Quantity, $image_name, $Pr_Category, $Pr_Supplier);";
    
                        $query = "INSERT INTO product(p_Name, p_Price, p_Quantity, p_Category, p_Supplier , p_image) VALUES  ('$Pr_Name', $Pr_Price, $Pr_Quantity, $Pr_Category, $Pr_Supplier , '$img_name');";
                        $runn = mysqli_query($a , $query);

                        if($runn){
                          echo  "<script>alert('Form Submited Successfully')</script>";
                        }else{
                            echo  "<script>alert('Cheak Your Corrections')</script>";
                        }
                    }; 
                    ?>
                  <!-- PHP Form Submit Work End -->

                  <!-- Content area start -->
                  
                  <form class="form" method="POST" enctype="multipart/form-data">
                      
                  <!-- ////////////If Get DropDown/// -->
                       <div>                        
                        <label for="">Product Category :</label>
                        <select name="pro_category" class="form-control" id="" required>
                            <option value="">Null</option>
                        <?php 
                  $query1 = "SELECT * FROM p_category";
                  $run1 = mysqli_query($a, $query1);
                  while($opt = mysqli_fetch_array($run1)){
                  ?>    
                    <option value="<?php echo $opt['c_id']; ?>"><ul><li><?php echo $opt['c_id']; ?></li></ul></option>
            <?php 
             };
            ?>
                        </select>
                      </div>
                      <br>
                       <!-- /////////////////////// -->

                       <!-- <label for="">Product Category :</label>
                       <input type="number" class="form-control" name="pro_category" id="" required><br> -->

                        <label for="">Product Name :</label>
                        <input type="text" class="form-control" name="pro_name" id="" required><br>
                        
                        <label for="">Product Quantity :</label>
                        <input type="number" class="form-control" name="pro_quantity" id="" required><br>

                        <label for="">Product image :</label>
                        <input type="file" class="form-control" name="pro_image" id=""><br>

                        <label for="">Product Price :</label>
                        <input type="number" class="form-control" name="pro_price" id="" required><br>

                        <!-- <label for="">Product Supplier :</label>
                        <input type="number" class="form-control" name="pro_supplier" id="" required><br> -->


                         <!-- ////////////Supplier Get DropDown/// -->
                       <div>                        
                        <label for="">Product Supplier :</label>
                        <select name="pro_supplier" class="form-control" id="" required>
                            <option value="">Null</option>
                        <?php 
                  $query2 = "SELECT * FROM supplier";
                  $run2 = mysqli_query($a, $query2);
                  while($opt = mysqli_fetch_array($run2)){
                  ?>    
                    <option value="<?php echo $opt['sup_id']; ?>"><ul><li><?php echo $opt['sup_id']; ?></li></ul></option>
            <?php 
             };
            ?>
                        </select>
                      </div> 
                      <br>
                       <!-- /////////////////////// -->

                        <input type="submit" name="submit" value="Submit" class="btn btn-primary" style="border-radius:10px;">

                    </form>
                    <br><hr><hr><br>
        

                    <table class="table">

                        <thead>
                            <tr>
                                <th>Sno:</th>
                                <th>Id</th>
                                <th>Product Category</th>
                                <th>Product Name</th>
                                <th>Product Quantity</th>
                                <th>Product Image</th>
                                <th>Product Price</th>
                                <th>Product Supplier</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php 
                        $query = "SELECT * FROM product";
                        $Sno = 0;
                        $run = mysqli_query($a, $query);
                        while($data = mysqli_fetch_array($run)){
                        ?>
                            <tr>
                            <td><?php echo ++$Sno ?></td>
                            <td><?php echo $data['p_id'] ?></td>
                            <td><?php echo $data['p_Category'] ?></td>
                            <td><?php echo $data['p_Name'] ?></td>
                            <td><?php echo $data['p_Quantity'] ?></td>
                            <td>
                                <img src="<?php echo "uploads/".$data['p_image'] ?>" width="50" height="50" alt="">
                            </td>

                            <td><?php echo $data['p_Price'] ?></td>
                            <td><?php echo $data['p_Supplier'] ?></td>
                            <td>
                            <a href="product_Delete.php?id=<?php echo $data['p_id'] ?>" class="btn btn-danger" style="border-radius: 15px;" onclick="return confirm('Are you sure you want to Delete this record?')" >Delete</a>
                            <a href="product_Update.php?id=<?php echo $data['p_id'] ?>" class="btn btn-info"  style="border-radius: 10px;"  onclick="return confirm('Are you sure you want to Update this record?')">Update</a>
                             </td>


                            </tr>
                        <?php }; ?>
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