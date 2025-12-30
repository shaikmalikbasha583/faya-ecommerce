<!DOCTYPE html>
<html>
<head>

	<title>Admin | FAYA - India's Largest Trading Business</title>

	<link rel="stylesheet" type="text/css" href="css/mystyle.css">

	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">

	<link rel="shortcut icon" href="images/favicon.jpg">

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>

	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">

	<script src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script>

	<script src="https://cdn.datatables.net/1.10.12/js/dataTables.bootstrap.min.js"></script>

	<link rel="stylesheet" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css">

	<style type="text/css">
		<?php include("customStyle.php"); ?>
	</style>

</head>
<body>
	<div class="top-bar">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="home.php">FAYA - India's Fastest Trading Business</a>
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
					<div class="col col-md-9">
						<div class="panel panel-default">
						    <div class="panel-heading"><h1 class="text text-info text-uppercase">Main Categories List</h1></div>
						    <div class="panel-body">
						    	<table class="table table-bordered" id="table_data">
									<thead>
										<tr>
											<td align="center" width="30%"><h3>ID</h3></td>
											<td align="center"><h3>Category Name</h3></td>
											<td align="center"><h3>Action</h3></td>
										</tr>
									</thead>
									<tbody>
										<?php
											include("connection.php");
											$sql = "SELECT * FROM main_categories ";
											$s = $conn->prepare($sql);
											if($s->execute())
											{
												$r = $s->fetchAll();
												if($s->rowCount() > 0)
												{
													$count = 0;
													foreach ($r as $row)
													{
														$count +=1;
														echo '<tr>
														<td align="center" >'.$count.'</td>
														<td align="center" >'.$row['main_cat_Name'].'</td>
														<td align="center" ><a href="edit_main_categories.php?id='.$row['main_cat_id'].'&name=edit" class="btn btn-info btn-sm">Edit</a>&nbsp; / &nbsp;<a href="edit_main_categories.php?id='.$row['main_cat_id'].'&name=delete" class="btn btn-danger btn-sm">Delete</a></td>
														</tr>';
													}
												}
												else
												{
													echo '<tr><td colspan="3" align="center" class="text text-danger"><h1>No Data Found</h1></td></tr>';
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
	<script type="text/javascript" src="js/jquery.min.js"></script>

	<script type="text/javascript" src="js/bootstrap.min.js"></script>

	<script type="text/javascript">
		$(document).ready(function(){
			$('#table_data').DataTables();
		});
	</script>
</body>
</html>





