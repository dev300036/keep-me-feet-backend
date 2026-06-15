<?php 
if(isset($_GET['id'])){
include("../commonfiles/config.php");
mysqli_query($con,"DELETE FROM inquiry WHERE inquiry_id='".$_GET['id']."'");
header("location:inquiry.php");
}
?>
