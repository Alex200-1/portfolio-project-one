<?php

	function Insert($scheduleid,$NoOfRQty)
	{
		include("inc/connect.php");
		$sql="SELECT * 
            FROM tbltourpackage tp, tblschedule s
            WHERE s.tourpackageid=tp.tourpackageid
            AND s.scheduleid='$scheduleid'";
			
		$query=mysqli_query($connection,$sql);
		
		if (mysqli_num_rows($query)<1)
		{
			return false;
		}
		
		$row=mysqli_fetch_array($query);	
		$scheduleid=$row['scheduleid'];	
		$Name=$row['tourpackagename'];
		$price=$row['price'];
		$DateFrom=$row['datefrom'];
		$DateTo=$row['dateto'];
		
		
		if(isset($_SESSION['BookingCart']))
		{
			$index=IndexOf($scheduleid);
			
			if ($index==-1)
			{
				$size=count($_SESSION['BookingCart']);
              
				$_SESSION['BookingCart'][$size]['scheduleid']=$scheduleid;
				$_SESSION['BookingCart'][$size]['name']=$Name;
				$_SESSION['BookingCart'][$size]['price']=$price;
                $_SESSION['BookingCart'][$size]['DateFrom']=$DateFrom;
                $_SESSION['BookingCart'][$size]['DateTo']=$DateTo;
                $_SESSION['BookingCart'][$size]['NoOfQty']=$NoOfRQty;	
			}
			else
			{
				$_SESSION['BookingCart'][$index]['scheduleid']=$scheduleid;
				$_SESSION['BookingCart'][$index]['name']=$Name;
				$_SESSION['BookingCart'][$index]['price']=$price;
				$_SESSION['BookingCart'][$index]['DateFrom']=$DateFrom;
                $_SESSION['BookingCart'][$index]['DateTo']=$DateTo;
				$_SESSION['BookingCart'][$index]['NoOfQty']=$NoOfRQty;
				$_SESSION['BookingCart'][$index]['NoOfQty']=$_SESSION['BookingCart'][$index]['NoOfQty']+$NoOfRQty;
			}
		}
		else
		{
			$_SESSION['BookingCart']=array();
			
			$_SESSION['BookingCart'][0]['scheduleid']=$scheduleid;
			$_SESSION['BookingCart'][0]['name']=$Name;
			$_SESSION['BookingCart'][0]['price']=$price;				
			$_SESSION['BookingCart'][0]['DateFrom']=$DateFrom;
			$_SESSION['BookingCart'][0]['DateTo']=$DateTo;
			$_SESSION['BookingCart'][0]['NoOfQty']=$NoOfRQty;
			
		}					
	}	
	
	function Remove($scheduleid)
	{
		$index=IndexOf($scheduleid);
		
		if ($index>-1)
		{
			unset($_SESSION['BookingCart'][$index]);
		}
		
		$_SESSION['BookingCart']=array_values($_SESSION['BookingCart']);
	}
	
	function Clear()
	{
		unset($_SESSION['BookingCart']);
	}
	
	function Get_TotalAmount()
	{
		if (!isset($_SESSION['BookingCart']))
		{
			return 0;
		}
		
		$total=0;
		$size=count($_SESSION['BookingCart']);
		
		for($i=0;$i<$size;$i++)
		{
			$NoOfQty=$_SESSION['BookingCart'][$i]['NoOfQty'];
			$price=$_SESSION['BookingCart'][$i]['price'];
			
			$total=$total+($price * $NoOfQty);
		}
		
			return $total;
	}


	// function IndexOf($scheduleid)
	// {
	// 	if (!isset($_SESSION['BookingCart']))
	// 		return -1;
			
	// 	$size=count($_SESSION['BookingCart']);
		
	// 	if ($size==0)
	// 		return -1;
			
	// 	for ($i=0;$i<$size;$i++)
	// 	{
	// 		if ($scheduleid==$_SESSION['BookingCart'][$i]['scheduleid'])
	// 		{
	// 			return $i;
	// 		}
	// 	}
		
	// 	return -1;
	// }

	function IndexOf($scheduleid)
	{
		if(isset($_SESSION['BookingCart']))
		{			
			$size=count($_SESSION['BookingCart']);
			if ($size==0)
			{
				return -1;
			}
			else{
						for ($i=0;$i<$size;$i++)
						{
							if ($scheduleid==$_SESSION['BookingCart'][$i]['scheduleid'])
							{
								return $i;
							}
						}
						return -1;
			}
		}
		else
		{
				return -1;
		}
	}
?>