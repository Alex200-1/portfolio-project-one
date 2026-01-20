<?php 
  session_start();
  include("inc/header.php");
  include("inc/autoid.php");
  include("admin/inc/connect.php");
  
  if(isset($_POST['btnSave'])) 
{
  $txtCustomerName=$_POST['txtCustomerName'];
  $cboRoleID=$_POST['cboRoleID'];
  $txtEmail=$_POST['txtEmail'];
  $txtPassword=$_POST['txtPassword'];
  $txtPhone=$_POST['txtPhone'];
  $txtAddress=$_POST['txtAddress'];

  //Upload Photo--------------------------------------------
  $FileCustomerPhoto=$_FILES['FileCustomerPhoto']['name'];    //  abc.jpg
  $Folder="CustomerPhoto/";                 //  CustomerPhoto/

  $FileName=$Folder . '_' . $FileCustomerPhoto;         // CustomerPhoto/_abc.jpg

  $copied=copy($_FILES['FileCustomerPhoto']['tmp_name'], $FileName);

  if (!$copied) 
  {
    echo "<p>Customer Photo Cannot Upload.</p>";
    exit();
  }

  //--------------------------------------------------------

  //Check Role already exist
  $checkEmail="SELECT * FROM customer
        WHERE Email='$txtEmail' ";
  $result=mysqli_query($connection,$checkEmail);
  $count=mysqli_num_rows($result);

  if ($count > 0) 
  {
    echo "<script>window.alert('Email already exist.')</script>";
    echo "<script>window.location='Customer_Entry.php'</script>";
  } 
  else
  {
    $query="INSERT INTO Customer 
      (CustomerName,RoleID,Email,Password,Phone,Address,CustomerPhoto)
      VALUES 
      ('$txtCustomerName','$cboRoleID','$txtEmail','$txtPassword','$txtPhone','$txtAddress','$FileName')
      ";
    $result=mysqli_query($connection,$query);
  }

  if($result)  //true
  {
    echo "<script>window.alert('Successfully Saved!')</script>";
  }
  else
  {
    echo "<p>Something went wrong in Customer Entry : " . mysqli_error($connection) . "</p>";
  }
}
    
 ?>

 <div class="hero-wrap js-fullheight" style="background-image: url('images/bg_2.jpg');">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="index.html">Tour Package</a></span> </p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Tour Package Deatil</h1>
          </div>
        </div>
      </div>
    </div>


		<section class="ftco-section contact-section ftco-degree-bg">
      <div class="container">
        <div class="row d-flex mb-5 contact-info">
          <div class="col-md-12 mb-4">
            <h2 class="h4">Customer Entry</h2>
          </div>
          
        </div>
        <div class="row block-9">
          <div class="col-md-12 pr-md-5">
            <form action="#">
              <div class="form-group">
                Customer ID:<input type="text" name="txtCustomerName" value="<?php echo AutoID("customer","customerid","Cus-",6); ?>" readonly class="form-control" />
              </div>
              <div class="form-group">
                <input type="text" name="txtName" placeholder="Enter Customer Name" required class="form-control"/>
              </div>
              <div class="form-group">
                <input type="text" name="txtCName" placeholder="Enter Company Name" required class="form-control"/>
              </div>
              <div class="form-group">
                <input type="email" name="txtEmail" placeholder="Enter Customer Name (Eg. example@email.com)" required class="form-control"/>
              </div>
              <div class="form-group">
                <input type="text" name="txtphone" placeholder="Enter Phone" required class="form-control"/>
              </div>
              <div class="form-group">
                <input type="password" name="txtPassword" placeholder="XXXXXXXXXXXXX" required class="form-control"/>
              </div>
              <div class="form-group">
                <textarea class="form-control" name="txtAddress" placeholder="Address(E.g.Home No, Street Name, Township)"></textarea>
              </div>
              
              <!-- <div class="form-group">
                <textarea name="" id="" cols="30" rows="7" class="form-control" value="<?php echo $Description; ?>"></textarea>
              </div> -->
              <div class="form-group">
                <input type="submit" value="Book Now" class="btn btn-primary py-3 px-5">
              </div>
            </form>
          
          </div>

          <!-- <div class="col-md-6" id="map"></div> -->
        </div>
      </div>
    </section>

  <script src="../js/jquery.min.js"></script>
  <script src="../js/jquery-migrate-3.0.1.min.js"></script>
  <script src="../js/popper.min.js"></script>
  <script src="../js/bootstrap.min.js"></script>
  <script src="../js/jquery.easing.1.3.js"></script>
  <script src="../js/jquery.waypoints.min.js"></script>
  <script src="../js/jquery.stellar.min.js"></script>
  <script src="../js/owl.carousel.min.js"></script>
  <script src="../js/jquery.magnific-popup.min.js"></script>
  <script src="../js/aos.js"></script>
  <script src="../js/jquery.animateNumber.min.js"></script>
  <script src="../js/bootstrap-datepicker.js"></script>
  <script src="../js/jquery.timepicker.min.js"></script>
  <script src="../js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="../js/google-map.js"></script>
  <script src="../js/main.js"></script>

<?php 
  include("inc/footer.php");
 ?>
