<?php 

include "../commonfiles/config.php";
if (isset($_GET['dietitian_id']))
{
 $id = $_GET['dietitian_id'];

 $delete=mysqli_query($con,"DELETE FROM `dietitian` WHERE `dietitian_id`= '$id' "); 
 echo "<script language='javascript'>alert('Data is Delete succesefully');
			window.location = 'detail.php';</script>";
}
else
header("location:detail.php");

?>