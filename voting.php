<?php 
	if (isset($_GET["tid"])) 
    {
      $tid=$_GET["tid"];
      $vno=$_GET["vno"];
      $cid=$_SESSION["customerid"];
      $vid=AutoID("tblvoting","votingid","V-",6);
      $date=date("Y-m-d");

      $query="INSERT INTO tblvoting VALUES ('$vid','$cid','$tid','$date', '$vno')";
      $result=mysqli_query($connection,$query);

      $qry=mysqli_query($connection,"UPDATE tblschedule
                                           SET vote=vote+'$vno'
                                               WHERE scheduleid='$tid'");
            
      if ($qry) {
           echo "<script>alert('Successfully Voated!')</script>";
           echo "<script>location='Tourpackage_List.php'</script>";
      }
      else
      {
          echo "<script>alert('Fail!')</script>";
      }
    }
 ?>