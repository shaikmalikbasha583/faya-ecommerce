<?php
session_start();
include("connection.php");
if (!isset($_SESSION['email']) AND !isset($_SESSION['name']) )
{
	header('location:index.php');	
}
$producer_email = $_SESSION['email'];/* This is used to create the Directory with producer email name. */
$producer_name = $_SESSION['name'];
?>
<!DOCTYPE html>
<html>
<head>

	<title>Admin | FAYA - India's Largest Trading Business</title>

	<link rel="stylesheet" type="text/css" href="css/mystyle.css">

	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">

	<link rel="shortcut icon" href="images/favicon.jpg">

	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">	

	<script type="text/javascript" src="js/jquery.min.js"></script>

	<script type="text/javascript" src="js/bootstrap.min.js"></script>

	<style type="text/css">
		<?php include("customStyle.php"); ?>
	</style>

</head>
<body>
	<div class="top-bar">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="home.php">FAYA - India's Fasting Trading Business</a>
			</div>
			<div class="navbar-left-panel">	
				<ul>
					<li><a href="logout.php"><i class="glyphicon glyphicon-log-in"></i>&nbsp;&nbsp;&nbsp;Logout</a></li>
					<li><a href=""><i class="glyphicon glyphicon-bell"></i>&nbsp;&nbsp;&nbsp;Notifications</a></li>
					<li><a href="home.php"><i class="glyphicon glyphicon-home"></i>&nbsp;&nbsp;&nbsp;Home</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div class="left-panel">
		<div class="brand-logo" align="center">
			<img src="images/logo.jpg" class="img img-thumbnail" width="100%" height="100%">
		</div>
		<div class="list-items">
			<?php include("sidebar_links.php"); ?>
		</div>
	</div>
	<div class="right-panel">
		<div id="mainContent" align="center">
			<div class="container" style="margin-top: 10px;">
				<div class="row">
					<div class="col col-md-12">
						<div class="panel panel-success">
							<div class="panel-heading">
								<h1>List of your Uploaded Items</h1>
							</div>
							<div class="panel-body panel-danger">
								<table class="table table-bordered">
									<thead>
										<tr>
											<th align="center">ID</th>
											<th align="center">Name</th>
											<th align="center">Item Price</th>
											<th align="center">Item Min Quantity</th>
											<th align="center">Description</th>
											<th align="center">Specification</th>
											<th align="center">Item Image 1</th>
											<th align="center">Item Image 2</th>
											<th align="center">Item Image 3</th>
											<th align="center">Action</th>
										</tr>
									</thead>
									<tbody>
										<?php

										$query = " SELECT * FROM `items` WHERE `agent_name` = '$producer_name' AND `agent_email` = '$producer_email'";
										$statement = $conn->prepare($query);
										if($statement->execute())
										{
											if($statement->rowCount() > 0)
											{
												$result = $statement->fetchAll();
												foreach($result as $row)
												{
													echo '
													<tr>
														<td align="center">'.$row["item_id"].'</td>
														<td align="center">'.$row["item_Name"].'</td>
														<td align="center">'.$row["item_price"].'</td>
														<td align="center">'.$row["item_min_quantity"].'</td>
														<td align="center">'.$row["Description"].'</td>
														<td align="center">'.$row["Specification"].'</td>
														<td align="center"><img src="'.$row["item_img_one"].'" class="img img-thumbnail" height="60" width="60"></td>
														<td align="center"><img src="'.$row["item_img_two"].'" class="img img-thumbnail" height="60" width="60"></td>
														<td align="center"><img src="'.$row["item_img_three"].'" class="img img-thumbnail" height="60" width="60"></td>
														<td align="center" width="12%">
															<a href="" class="btn btn-xs btn-info edit" id="'.$row["item_id"].'">Edit</a> / <a href="" id="'.$row["item_id"].'" class="btn btn-xs btn-danger delete">Delete</a>
														</td>
													</tr>
													';										
												}																				
											}
											else
											{
												echo '
												<tr>
													<td colspan="10" align="center"><h1 class="text text-danger text-uppercase">No Data Found..</h1></td>
												</tr>
												';
											}
										}
										else
										{
											echo'<script type="text/javascript">alert("Something went wrong..");</script>';
										}

										 ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div><!-- Container -->
		</div>				
	</div>
	<script type="text/javascript" src="js/jquery.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
	<script type="text/javascript">
		$(document).ready(function(){
			
		});
	</script>
</body>
</html>