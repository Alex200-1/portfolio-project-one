<?php 
  session_start();
  include("inc/header.php");
  include("inc/autoid.php");
  include("inc/connect.php");
  include_once('Bookingcartfunction.php');
  
 ///////customer/////////
    $customerid=$_SESSION["customerid"];
    $insert="SELECT * from tblcustomer 
            where customerid='$customerid'";
        $ret=mysqli_query($connection,$insert);
        $row=mysqli_fetch_array($ret);


    if(isset($_POST["btnsubmit"]))
    {
        $id=$_POST['txtbookingid'];
        $customerid=$_POST['txtcustomerid'];
        $paymentid=$_POST['txtpaymentid'];
        $date=$_POST['txtdate'];
        $totalamount=$_POST['txttotalamount'];
        $paymenttypeID=$_POST['cbopaymenttypeID'];
        
        /////////order 
        $qry=mysqli_query($connection,"INSERT INTO tblbooking VALUES ('$id','$date','$customerid','$totalamount','$paymenttypeID','booked')");
        /////////payment 
        $qry=mysqli_query($connection,"INSERT INTO tblpayment VALUES ('$paymentid','$date','$id','$totalamount')");


      ///////// detail
      $BookingCartSize = count($_SESSION['BookingCart']);
      for($i=0; $i<$BookingCartSize; $i++)
      {
        $scheduleid=$_SESSION['BookingCart'][$i]['scheduleid'];
        $NoOfQty =$_SESSION['BookingCart'][$i]['NoOfQty'];
        $amount =$_SESSION['BookingCart'][$i]['price'] * $_SESSION['BookingCart'][$i]['NoOfQty'];
    
        mysqli_query($connection,"INSERT INTO tblbookingdetail values('$id','$scheduleid','$NoOfQty','$amount')");

        mysqli_query($connection,"UPDATE tblschedule 
                                      SET noofavailable = noofavailable-'$NoOfQty'
                                      WHERE scheduleid='$scheduleid'");
      }



        if($qry)
        {
          $_SESSION['BookingCart']=null;
          echo "<script>alert('Check Out Success! Please pay with the account names with Daw Chaw Khin for KBZPay(09-796767876) and CBPay(0001-9999-8888-0981)')</script>";
          echo "<script>location='Tourpackage_list.php'</script>";
        }
        else
        {
          echo mysqli_error ($connection);
        }
      } 
 ?>

 <div class="hero-wrap js-fullheight" style="background-image: url('images/bg_2.jpg');">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="Tourpackage_List.php">Tourpakage List</a></span> </p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">CheckOut</h1>
          </div>
        </div>
      </div>
    </div>


		<section class="ftco-section contact-section ftco-degree-bg">
      <div class="container">
        <div class="row d-flex mb-5 contact-info">
          <div class="col-md-12 mb-4">
            <h2 class="h4">Check Out</h2>
          </div>
          
        </div>
        <div class="row block-9">
          <div class="col-md-12 pr-md-5">
            <?php   
                if (!isset($_SESSION['BookingCart']))
                {
                    echo '<script type="text/javascript">
                        alert("You do not make any BookingCart!!");
                        window.location.href="Tourpackage_list.php";
                        </script>';
                    exit();
                }
            ?>
            <p style="background-color: #fc3f00; color: white; text-align: center; font-weight: bold;">
            KBZ Pay- Daw Chaw Khin(09-796767876) <br>
            CB Pay- Daw Chaw Khin(0001-9999-8888-0981) <br>
            </p>
            <form action="#" method="post" enctype="multipart/form-data">
              <input type="hidden" name="txtbookingid" value="<?php echo AutoID("tblbooking","bookingid","Bk-",6); ?>" >
               <input type="hidden" name="txtpaymentid" value="<?php echo AutoID("tblpayment","paymentid","Pmt-",6); ?>" >
              <input type="hidden" name="txtcustomerid" value="<?php echo $customerid; ?>">
              <div class="form-group">
                Customer: <input type="text" name="txtname" class="form-control" value="<?php echo $row['name'] ?>" readonly>
              </div>
              <div class="form-group">
                Date: <input type="text" class="form-control" name="txtdate" value="<?php echo date("Y-m-d") ?>" readonly>
              </div>
              <div class="form-group">
                Total Amount (mmk): 
             <input type="text" class="form-control" name="txttotalamount" value="<?php echo Get_TotalAmount() ?>" readonly>
              </div>
              <div class="form-group"><select class="form-control" name="cbopaymenttypeID">

                <option>--Choose Payment Method--</option>
                <?php 
                    $select=mysqli_query($connection,"SELECT * FROM tblpaymenttype");
                    $count=mysqli_num_rows($select);
                    for ($i=0; $i < $count ; $i++) 
                    { 
                      $data=mysqli_fetch_array($select);
                      $paymenttypeid=$data['paymenttypeid'];
                      $paymenttype=$data['paymenttype'];

                      echo "<option value='$paymenttypeid'>$paymenttype</option>";
                      
                    }
              ?>
            </select>
              </div>
              
              <div class="form-group">
                <input type="submit" value="CheckOut" name="btnsubmit" class="btn btn-primary py-3 px-5">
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
