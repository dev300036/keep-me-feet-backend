<?php 
if(isset($_GET['id'])){
include("../commonfiles/config.php");
$abc=mysqli_query($con,"DELETE FROM client WHERE  client_id='".$_GET['id']."'");
if($abc) {
		
		echo "<script language='javascript'>alert('Delete Client Information...');
			window.location = 'detail.php';</script>";	
		
	}

}
?>
