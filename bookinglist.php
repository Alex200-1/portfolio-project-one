<?php 
  session_start();
  $cid=$_SESSION['customerid'];
  include("inc/header.php");
  include("inc/connect.php");
  $sqlSelect="SELECT * 
                    FROM qry_booking 
                    where customerid='$cid'";
  $query=mysqli_query($connection,$sqlSelect) or die(mysqli_error($connection));
  $count=mysqli_num_rows($query);

  if ($count==0) {
    echo '<script type="text/javascript">
            alert("You do not make any Booking!!");
            window.location.href="Tourpackage_list.php";
            </script>';
        exit();
}

 ?>

 <div class="hero-wrap js-fullheight" style="background-image: url('images/bg_2.jpg');">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
      <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
        <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="index.html">Home</a></span> </p>
        <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Tour Package</h1>
      </div>
    </div>
  </div>
</div>

		<section class="ftco-section bg-light">
      <div class="container">
        <div class="row justify-content-start mb-5 pb-3">
          <div class="col-md-7 heading-section ftco-animate">
            <span class="subheading">Special Offers</span>
            <h2 class="mb-4"><strong>Booked</strong> Tour Package List</h2>
          </div>
        </div>        
      </div>

      <div class="container-fluid">
        <div class="row">
          
          <div class="table-responsive">
              <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>bookingid</th>
                    <th>bookingdate</th>  
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Tour Package</th> 
                    <th>Departure Date</th> 
                    <th>Arrival Date</th> 
                    <th>Travellers</th> 
                    <th>Amount</th> 
                    <th>Status</th> 
                    <th></th> 
                </thead>
              <tbody>
              <?php
    
              while ($row=mysqli_fetch_array($query))
              {
                  ?>
                  <tr>
                  <td><?php echo $row['bookingid']; ?></td>
                  <td><?php echo $row['bookingdate']; ?></td>
                  <td><?php echo $row['name']; ?></td>
                  <td><?php echo $row['phone']; ?></td>
                  <td><?php echo $row['email']; ?></td>
                  <td><?php echo $row['tourpackagename']; ?></td>
                  <td><?php echo $row['datefrom']; ?></td>
                  <td><?php echo $row['dateto']; ?></td>
                  <td><?php echo $row['noofpeople']; ?></td>
                  <td><?php echo $row['amount']; ?></td>
                  <td><font style="color:blue;"> <?php echo $row['status']; ?></font></td>
                
                  <td><?php echo "<a href='feedback.php?bookingid=".$row['bookingid']."'>Feedback </a>" ?></td>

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

<?php 
  include("inc/footer.php");
 ?>
