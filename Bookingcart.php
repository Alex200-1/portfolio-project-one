<?php 
  session_start();
  include("inc/header.php");
  include("inc/connect.php");
  include_once('Bookingcartfunction.php');
  
  if(isset($_POST['action']))
    {
        if($_POST['action']=="reserve")
        {
            $scheduleid=$_POST['txtscheduleid'];
            echo $qty=$_POST['NoOfQty'];
            
            // $sql="SELECT *
            //         FROM tbltourpackage tp, tblschedule s, tbltourleader tl
            //         WHERE s.tourpackageid=tp.tourpackageid
            //         AND tl.tourleaderid=s.tourleaderid
            //         where s.scheduleid='$scheduleid'";

            // $query=mysqli_query($connection,$sql);
            // $row_item=mysqli_fetch_array($query);
            
            $statusOK=Insert($scheduleid,$qty);          
        }
    }
    if(isset($_GET['action']))
    {
        if ($_GET['action']=="remove")
        {
            $scheduleid=$_GET['scheduleid'];
            Remove($scheduleid);
        }
        elseif ($_GET['action']=="ClearBookingCart")
        {
            Clear();
            echo '<script type="text/javascript">
                alert("You cleared all booking list.");
                window.location.href="Tourpackage_List.php";
                </script>';
        }
    }
    
 ?>

 <div class="hero-wrap js-fullheight" style="background-image: url('images/bg_2.jpg');">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="Tourpackage_Detail.php">Tour Package Detail</a></span> </p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Booking List</h1>
          </div>
        </div>
      </div>
    </div>


		<section class="ftco-section contact-section ftco-degree-bg">
      <div class="container">
        <div class="row d-flex mb-5 contact-info">
          <div class="col-md-12 mb-4">
            <h2 class="h4">Booking List</h2>
          </div>
          
        </div>
        <div class="row block-9">
          <div class="col-md-12 pr-md-5">
             <form action="#"  method="post" >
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
            
            <input type="hidden" name="action"/ >
            <div class="table-wrapper">
            <table class="table">
             <thead>
                <tr>
                  <th> Schedule ID </th>
                  <th> Tourpackage Name </th>
                  <th> Price(mmk) </th>
                  <th> DateFrom </th>
                  <th> DateTo </th>
                  <th> No of Traveller </th>
                  <th> Amount(mmk) </th>
                  <th> Action </th>
                </tr>
              </thead>
                 <?php
                    $size=count($_SESSION['BookingCart']);

                    
                    for($i=0;$i<$size;$i++)
                    {
                              
              ?>    <tr>
                        <td><?php echo $_SESSION['BookingCart'][$i]['scheduleid'] ?></td>
                        <td><?php echo $_SESSION['BookingCart'][$i]['name'] ?></td>
                        <td><?php echo $_SESSION['BookingCart'][$i]['price'] ?></td>
                        <td><?php echo $_SESSION['BookingCart'][$i]['DateFrom'] ?></td>
                        <td><?php echo $_SESSION['BookingCart'][$i]['DateTo'] ?></td>
                        <td><?php echo $_SESSION['BookingCart'][$i]['NoOfQty'] ?></td>
                        <td><?php echo $_SESSION['BookingCart'][$i]['price'] * $_SESSION['BookingCart'][$i]['NoOfQty'] ?></td>
                        <td>
                            <a href="BookingCart.php?action=remove&scheduleid=<?php 
                            echo $_SESSION['BookingCart'][$i]['scheduleid'] ?>">Remove</a>
                        </td>
                    </tr>
              <?php             
                      }
              ?>
              </table>

              <br>
              Total Amount : <?php echo Get_TotalAmount() ?>MMK<br/>
              
              <br><br>
              <a href="Tourpackage_List.php">Choose another tour package  |</a> 
              
              <a href="BookingCart.php?action=ClearBookingCart">Clear All Booking List  |</a>

              <?php if (isset( $_SESSION["customerid"])) { ?> 
                  <a href="checkout.php">Check Out </a>   
              <?php } else { ?>  
                  Please <a href="customer_login.php">Login</a> first. If you don't have an account, click <a href="customer_register.php">here</a> to register. 
              <?php } ?>  
             
                </table> 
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
