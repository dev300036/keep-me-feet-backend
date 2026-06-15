<?php 
if(isset($_GET['id'])){
include("../commonfiles/config.php");
$abc=mysqli_query($con,"DELETE FROM package WHERE  package_id='".$_GET['id']."'");
if($abc) {
		
		echo "<script language='javascript'>alert('Package Delete Completed..');
			window.location = 'package.php';</script>";	
		
	}
}
?>
