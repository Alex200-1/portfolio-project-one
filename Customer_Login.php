<?php 
  session_start();
  include("inc/header.php");
  include("inc/connect.php");
  
  if(isset($_POST['btnlogin'])) 
  {
    $txtEmail=$_POST['txtEmail'];
    $txtPassword=$_POST['txtPassword'];
    //--------------------------------------------------------

    //Check Role already exist
    $checkEmail="SELECT * FROM tblcustomer
          WHERE Email='$txtEmail' 
          AND Password='$txtPassword'";
    $result=mysqli_query($connection,$checkEmail);
    $count=mysqli_num_rows($result);
    $row=mysqli_fetch_array($result);

    if($count==0)
    {
        if(!isset($_COOKIE['loginCount']))
        {   
            $logInCount=1;
        }
        else
        {
            $logInCount=$_COOKIE['loginCount'];
            $logInCount++;
        }
        setcookie('loginCount',$logInCount,time()+100);
        if($logInCount>=3)
        {
            die("login fail 3 times,Try again in 1 minute");
        }
        else
        {
            echo '<script type="text/javascript">alert("CHECK Username and Password correctly");
                   window.location.href="Customer_Login.php";</script>';
        }
    }
    else
    {
        $_SESSION["customerid"]=$row["customerid"];
        $_SESSION["name"]=$row["name"];
        echo '<script type="text/javascript">alert("Success");
                   window.location.href="Tourpackage_list.php";</script>';
    }    
  }
    
 ?>

 <div class="hero-wrap js-fullheight" style="background-image: url('images/bg_2.jpg');">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="index.html">Home</a></span> </p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Custome Login</h1>
          </div>
        </div>
      </div>
    </div>


		<section class="ftco-section contact-section ftco-degree-bg">
      <div class="container">
        <div class="row d-flex mb-5 contact-info">
          <div class="col-md-12 mb-4">
            <h2 class="h4">Customer Login</h2>
          </div>
          
        </div>
        <div class="row block-9">
          <div class="col-md-12 pr-md-5">
            <form action="#" method="post" enctype="multipart/form-data">
              
              <div class="form-group">
                Email:
                <input type="email" name="txtEmail" placeholder="Enter Email (Eg. example@email.com)" required class="form-control"/>
              </div>
              
              <div class="form-group">
                Password:
                <input type="password" name="txtPassword" placeholder="XXXXXXXXXXXXX" required class="form-control"/>
              </div>
              
              <div class="form-group">
                <input type="submit" value="Login" name="btnlogin" class="btn btn-primary py-3 px-5">
                <input type="reset" value="Cancel" class="btn btn-primary py-3 px-5">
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
