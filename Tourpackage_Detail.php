<?php 
  session_start();
  include("inc/header.php");
  include("inc/connect.php");
  
  $scheduleid=$_GET["sid"];

  $sql2="SELECT * 
            FROM tbltourpackage tp, tblschedule s, tbltourleader tl
            WHERE s.tourpackageid=tp.tourpackageid
            AND tl.tourleaderid=s.tourleaderid
            AND s.scheduleid='$scheduleid'";
    $qry2=mysqli_query($connection,$sql2);
    $row=mysqli_fetch_array($qry2);
    $image=$row['scheduleimage'];
    $name=$row['tourpackagename'];
    $price=$row['price'];
    $sid=$row['scheduleid'];
    $description=$row['description'];
    $tourleadername=$row['tourleadername'];
    $datefrom=$row['datefrom'];
    $dateto=$row['dateto'];
    $Description=$row['description'];
    $NoOfAvailable=$row['noofavailable'];
  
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
            <h2 class="h4">Tour Package Detail</h2>
          </div>
          
        </div>
        <div class="row block-9">
          <div class="col-md-12 pr-md-5">
            <form action="BookingCart.php" method="post">
              <div class="form-group">
                Tourpackage Name:<input type="text" class="form-control" value="<?php echo $name; ?>" readonly>
              </div>
              <div class="form-group">
                Price:<input type="text" class="form-control" value="<?php echo $price; ?>" readonly>
              </div>
              <div class="form-group">
                Date From:<input type="text" class="form-control" value="<?php echo $datefrom; ?>"readonly>
              </div>
              <div class="form-group">
                Date To:<input type="text" class="form-control" value="<?php echo $dateto; ?>"readonly>
              </div>
              <div class="form-group">
                Tourleader Name:<input type="text" class="form-control" value="<?php echo $tourleadername; ?>"readonly>
              </div>
              <div class="form-group">
                Date From:<input type="text" class="form-control" value="<?php echo $datefrom; ?>"readonly>
              </div>
              <div class="form-group">
                Available Traveller:<input type="text" class="form-control" value="<?php echo $NoOfAvailable; ?>"readonly>
              </div>
              <div class="form-group">
                Description:<input type="text" class="form-control" value="<?php echo $Description; ?>"readonly>
              </div>
              <div class="form-group">
                No of Traveller(*):<input type="number" class="form-control" value="1" min="1"  name="NoOfQty" required>
              </div>
              <!-- <div class="form-group">
                <textarea name="" id="" cols="30" rows="7" class="form-control" value="<?php echo $Description; ?>"></textarea>
              </div> -->
              <div class="form-group">
                <input type="submit" value="Book Now" class="btn btn-primary py-3 px-5">
                <input type="hidden" name="action" value="reserve">
                <input type="hidden" name="txtscheduleid" value="<?php echo $scheduleid;?>">
              </div>
            </form>
          
          </div>

          <!-- <div class="col-md-6" id="map"></div> -->
        </div>
      </div>


      <?php 
        $sqlSelect="SELECT * 
                    FROM qry_feedback f, qry_booking b
                    where b.bookingid=f.bookingid 
                    and b.scheduleid='$scheduleid'";
        $query=mysqli_query($connection,$sqlSelect) or die(mysqli_error($connection));
       ?>
      <div class="container-fluid">
        <h3>Review Customers' Feedback</h3>
      <div class="row">
      <div class="table-responsive">
              <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Tour Package</th> 
                    <th>feedbackdate</th>  
                    <th>Customer Name</th>
                    <th>Feedback</th> 
                </thead>
              <tbody>
              <?php
    
              while ($row=mysqli_fetch_array($query))
              {
                  ?>
                  <tr>
                  <td><?php echo $row['tourpackagename']; ?></td>
                  <td><?php echo $row['date']; ?></td>
                  <td><?php echo $row['name']; ?></td>
                  <td><font style="color:blue;"> <?php echo $row['feedback']; ?></font></td>
                  </tr>
                  <?php
              }//end of while loop
              ?>
            </tbody>  
            </table>
          </div>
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
