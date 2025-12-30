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
					<div class="col col-md-6">
						<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" enctype="multipart/form-data">
							<table class="table table-bordered table-hovered" align="center" id="table_data">
								<thead>
									<tr class="bg-info">
										<td colspan="2" align="center"><h1>Adding Main Categories</h1></td>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td align="right" width="50%"><b>Name :</b></td>
										<td><input type="text" name="main_cat_name" id="main_cat_name" class="form-control" placeholder="Enter main category name.." required></td>
									</tr>
									<tr>
										<td align="center"><input type="submit" name="submit" id="submit" value="Add !" class="btn btn-success"></td>
										<td align="center"><input type="reset" name="submit" id="submit" value="Cancel !" class="btn btn-danger"></td>
									</tr>
								</tbody>
							</table>
						</form>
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
</body>
</html>





