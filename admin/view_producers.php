<!DOCTYPE html>
<html>
<head>

	<title>Admin | FAYA - India's Largest Trading Business</title>

	<link rel="stylesheet" type="text/css" href="css/mystyle.css">

	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">

	<link rel="stylesheet" type="text/css" href="css/jquery.dataTables.min.css">

	<link rel="shortcut icon" href="images/favicon.jpg">

	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">

	<script type="text/javascript" src="js/jquery.min.js"></script>

	<script type="text/javascript" src="js/jquery.dataTables.min.js"></script>

	<script type="text/javascript" src="js/bootstrap.min.js"></script>

	<style type="text/css">
		<?php include("customStyle.php"); ?>
	</style>

</head>
<body>
	<div class="top-bar">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="home.php">FAYA - India's Largest Trading Business</a>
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
		<div id="mainContent" align="center"><br />
			<div class="container">
				<div class="row justify-content-center">
					<div class="col col-md-12">
						<div class="panel panel-success">
							<div class="panel-heading">
								<h3 class="text text-uppercase">your producers list</h3>
							</div>
							<div class="panel-body">
								<table class="table table-bordered" align="center" id="output_table">
									<thead>
										<tr>
											<td align="center"><b>Agent Name</b></td>
											<td align="center"><b>Agent EmailID</b></td>
											<td align="center"><b>Agent Mobile</b></td>
											<td align="center"><b>Agent Shop Name</b></td>
											<td align="center"><b>Agent Shop Address</b></td>
										</tr>
									</thead>
									<tbody>
										<?php
										include("connection.php");
										$sql = "SELECT * FROM `producer` WHERE `agent_status` = 1 ";
										$statement = $conn->prepare($sql);
										if($statement->execute())
										{
											if($statement->rowCount() > 0)
											{
												$result = $statement->fetchAll();
												foreach($result as $row)
												{
													echo '
														<tr>
															<td align="center">'.$row['agent_name'].'</td>
															<td align="center">'.$row['agent_email'].'</td>
															<td align="center">'.$row['agent_mobile'].'</td>
															<td align="center">'.$row['agent_shop_name'].'</td>
															<td align="center">'.$row['agent_address'].'</td>
														</tr>
													';
												}
											}
											else
											{
												echo '<td colspan="6" align="center"><h1 class="text text-danger">No Data Found</h1></td>';
											}
										}
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>						
			</div>
		</div>				
	</div>
	<?php
	include("connection.php");
	if(isset($_POST["submit"]))
	{
		$main_cat_name = $_POST["main_cat_name"];		
		$sql = " INSERT INTO `main_categories`(`main_cat_Name`) VALUES ('$main_cat_name') ";
		$statement = $conn->prepare($sql);
		if($statement->execute())
		{
			echo '<script type="text/javascript">alert("Successfully Added..");</script>';
		}
		else
		{
			echo '<script type="text/javascript">alert("Something went wrong..");</script>';
		}

	}
	?>
	<script type="text/javascript" src="js/jquery.min.js"></script>

	<script type="text/javascript" src="js/bootstrap.min.js"></script>

	<script type="text/javascript">
		$(document).ready(function(){
			$("#output_table").DataTables();
		});
	</script>
</body>
</html>





