<?php 
	//PRINT ADVERTISEMENTS
	if(isset($_GET['nutrition']))
	{
			header("Content-type: application/vnd-ms-excel");
			header("Content-Disposition: attachment; filename=nutrition.xls");
		 ?>
		 <table border="1">
		 	<tr>
                <td colspan="5" style="text-align:center;"><p style="word-wrap:break-word; width:100px;"><strong><h4>User Details</h4></strong></p></td>
            </tr>
		    <tr>
		    	<th>No</th>
				<th>First Name</th>
				<th>Last Name</th>
				<th>DOB</th>
				<th>EMAIL</th>
				<th>Phone</th>
				<th>Address</th>
			</tr>
			<?php
		include("datab.php");
				
	 $show=mysqli_query($con,"select * from user where user_roleid='2'");
	

			$i=1; 
			while($data= mysqli_fetch_assoc($show)){
				echo '
				<tr>
					<td>'.$i.'</td>
					
					<td>'.$data['user_fname'].'</td>
					<td>'.$data['user_lname'].'</td>
					<td>'.$data['user_dob'].'</td>
					<td>'.$data['user_emailid'].'</td>
					<td>'.$data['user_contactno'].'</td>
					<td>'.$data['user_address'].'</td>
				</tr>
				';
			}?>
	</table>		
	<?php		
	}
	if(isset($_GET['user_id']))
	{
			header("Content-type: application/vnd-ms-excel");
			header("Content-Disposition: attachment; filename=User.xls");
		 ?>
		 <table border="1">
		 	<tr>
                <td colspan="5" style="text-align:center;"><p style="word-wrap:break-word; width:100px;"><strong><h4>User Details</h4></strong></p></td>
            </tr>
		    <tr>
		    	<th>No</th>
				<th>First Name</th>
				<th>Last Name</th>
				<th>DOB</th>
				<th>EMAIL</th>
				<th>Phone</th>
				<th>Address</th>
			</tr>
			<?php
		include("datab.php");
				
	 $show=mysqli_query($con,"select * from user where user_roleid='1'");
	

			$i=1; 
			while($data= mysqli_fetch_assoc($show)){
				echo '
				<tr>
					<td>'.$i.'</td>
					
					<td>'.$data['user_fname'].'</td>
					<td>'.$data['user_lname'].'</td>
					<td>'.$data['user_dob'].'</td>
					<td>'.$data['user_emailid'].'</td>
					<td>'.$data['user_contactno'].'</td>
					<td>'.$data['user_address'].'</td>
				</tr>
				';
			}?>
	</table>		
	<?php		
	}
	if(isset($_GET['package']))
	{
			header("Content-type: application/vnd-ms-excel");
			header("Content-Disposition: attachment; filename=Package.xls");
		 ?>
		 <table border="1">
		 	<tr>
                <td colspan="5" style="text-align:center;"><p style="word-wrap:break-word; width:100px;"><strong><h4>Package Details</h4></strong></p></td>
            </tr>
		    <tr>
		    	<th>No</th>
				<th>Package Name</th>
				<th>Package Description</th>
				<th>Package Price</th>
				<th>Date</th>
				
			</tr>
			<?php
		include("datab.php");
				
	 $show=mysqli_query($con,"select * from package");
	

			$i=1; 
			while($data= mysqli_fetch_assoc($show)){
				echo '
				<tr>
					<td>'.$i.'</td>
					
					<td>'.$data['package_name'].'</td>
					<td>'.$data['package_description'].'</td>
					<td>'.$data['package_price'].'</td>
					
					<td>'.$data['package_date'].'</td>
				</tr>
				';
			}?>
	</table>		
	<?php		
	}
	if(isset($_GET['inq']))
	{
			header("Content-type: application/vnd-ms-excel");
			header("Content-Disposition: attachment; filename=Inquiry.xls");
		 ?>
		 <table border="1">
		 	<tr>
                <td colspan="5" style="text-align:center;"><p style="word-wrap:break-word; width:100px;"><strong><h4>Inquiry Details</h4></strong></p></td>
            </tr>
		    <tr>
		    	<th>No</th>
				<th>Email Id</th>
				<th>Contact No</th>
				<th>Message</th>
				
				
			</tr>
			<?php
		include("datab.php");
				
	 $show=mysqli_query($con,"select * from inquiry");
	

			$i=1; 
			while($data= mysqli_fetch_assoc($show)){
				echo '
				<tr>
					<td>'.$i.'</td>
					
					<td>'.$data['email_id'].'</td>
					<td>'.$data['contact_no'].'</td>
					<td>'.$data['message'].'</td>
					
					
				</tr>
				';
			}?>
	</table>
	<?php  }

?>
	





