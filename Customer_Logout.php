<?php
	session_start();	
	session_destroy();
	$_SESSION["customerid"]=null;
	$_SESSION["name"]=null;
	header("Location:index.php");
?>
