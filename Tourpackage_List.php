<?php 
  session_start();
  include("inc/header.php");
  include("inc/connect.php");
  include("inc/autoid.php");
  $sql2="SELECT * 
            FROM tbltourpackage tp, tblschedule s
            WHERE s.tourpackageid=tp.tourpackageid";
    $qry2=mysqli_query($connection,$sql2);
    $count=mysqli_num_rows($qry2);
    $row=mysqli_fetch_array($qry2);


    if (isset($_GET["sid"])) 
    {
      $sid=$_GET["sid"];
      $vno=$_GET["vno"];
      $cid=$_SESSION["customerid"];
      $vid=AutoID("tblvoting","votingid","V-",6);
      $date=date("Y-m-d");

      $sql_v="SELECT * 
            FROM tblvoting 
            WHERE scheduleid='$sid'
            AND customerid='$cid'";
      $qry_v=mysqli_query($connection,$sql_v);
      $count_v=mysqli_num_rows($qry_v);

      if($count_v==0)
      {
        $query="INSERT INTO tblvoting VALUES ('$vid','$cid','$sid','$date', '$vno')";
        $result=mysqli_query($connection,$query);

        $qry=mysqli_query($connection,"UPDATE tblschedule
                                             SET vote=vote+'$vno'
                                                 WHERE scheduleid='$sid'");            
        if ($qry) {
             echo "<script>alert('Successfully Voated!')</script>";
             echo "<script>location='Tourpackage_List.php'</script>";
        }
        else
        {
            echo "<script>alert('Voate Failed!')</script>";
        }
        
      }
      else
      {
          echo "<script>alert('Already Voated!')</script>";
      }

      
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
            <h2 class="mb-4"><strong>Top</strong> Tour Packages</h2>
          </div>
        </div>        
      </div>

      <div class="container-fluid">
        <div class="row">
          <?php
            for($row=0;$row<$count;$row+=4)
            {
                $innerselect="SELECT * 
                                FROM tbltourpackage tp, tblschedule s, tbltourleader tl
                                WHERE s.tourpackageid=tp.tourpackageid
                                AND tl.tourleaderid=s.tourleaderid
                                ORDER BY tp.tourpackageid DESC LIMIT $row,4";
                $innerRun=mysqli_query($connection,$innerselect);
                $innercount=mysqli_num_rows($innerRun);
                for($column=0;$column<$innercount;$column++)
                {
                    $data=mysqli_fetch_array($innerRun);
                    $image=$data['scheduleimage'];
                    $name=$data['tourpackagename'];
                    $price=$data['price'];
                    $sid=$data['scheduleid'];
                    $datefrom=$data['datefrom'];
                    $dateto=$data['dateto'];
                    $tourleadername=$data['tourleadername'];
                    $vote=$data['vote'];

          ?>
          <div class="col-sm col-md-6 col-lg ftco-animate">
            <div class="destination">
              <?php echo "<a href='Tourpackage_Detail.php?sid=".$data['scheduleid']."' class='img img-2 d-flex justify-content-center align-items-center' style='background-image: url(Photos/$image);'>";
               ?>
                <div class="icon d-flex justify-content-center align-items-center">
                  <span class="icon-search2"></span>
                </div>
              </a>
              <div class="text p-3">
                <div class="d-flex">
                  <div class="one">
                    <h3><a href="#"><?php echo $name; ?></a></h3>
                    <p class="rate">
                      <i class="icon-star"></i>
                      <i class="icon-star"></i>
                      <i class="icon-star"></i>
                      <i class="icon-star"></i>
                      <i class="icon-star-o"></i>
                      <span>8 Rating</span>
                    </p>
                  </div>
                  <div class="two">
                    <span class="price"><?php echo $price; ?> mmk</span>
                  </div>
                </div>
                <p>Departure: <?php echo $datefrom; ?></p>
                <p class="days"><span>Arrival: <?php echo $dateto; ?></span></p>
                <p class="days"><span>Tour Leader: <?php echo $tourleadername; ?></span></p>
                <hr>
                <p class="bottom-area d-flex">
                  <span>
                    <?php 
                      if (isset($_SESSION["customerid"])) {
                      ?>
                      <a href='Tourpackage_List.php?sid=<?php echo $data['scheduleid']?>&vno=1'><img src="images/like3.png" width="30" height="30"></a>
                        <a href='Tourpackage_List.php?sid=<?php echo $data['scheduleid']?>&vno=-1'><img src="images/unlike.jpeg" width="40" height="40"></a> 
                      <?php
                      }
                     ?>
                  </span>
                        
                  <span class="ml-auto"><a href="#">Voting: <?php echo $vote; ?></a></span>
                </p>
              </div>
            </div>
          </div>

          <?php 
            }
          }

           ?>
          
        </div>
      </div>
    </section>

<?php 
  include("inc/footer.php");
 ?>
