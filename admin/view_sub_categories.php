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
					<div class="col col-md-6 col-offset-3">
						<div class="panel panel-default">
						    <div class="panel-heading"><h1 class="text text-info text-uppercase">Sub Categories List</h1></div>
						    <div class="panel-body">
						    	<div class="form-group">
						    		<select class="form-control" id="main_cat_id" name ="main_cat_id" style="height: 35px;">
							    		<option class="form-control" value="">Please select Main Category</option>
							    		<?php
							    		include("connection.php");
							    		$query = "SELECT * FROM `main_categories` ORDER BY main_cat_Name ASC ";
							    		$statement = $conn->prepare($query);
							    		$statement->execute();
							    		$r = $statement->fetchAll();
							    		foreach($r as $row)
							    		{
							    			echo '<option class="form-control" value="'.$row["main_cat_id"].'">'.$row["main_cat_Name"].'</option>';
							    		}
							    		?>
							    	</select>
						    	</div>
							    	
						    	<table class="table table-bordered" id="display_table">
									<thead>
										<tr>
											<td align="center"><h4>ID</h4></td>
											<td align="center"><h4>Product Name</h4></td>
											<td align="center"><h4>Product Min Value</h4></td>
											<td align="center"><h4>Product Max Value</h4></td>
											<td align="center"><h4>Main Category Name</h4></td>
											<td align="center"><h4>Image</h4></td>
										</tr>
									</thead>
									<tbody id="display_table_data">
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
			var id=0;

			display_items(id);

			function display_items(id)
			{
				var action = "fetch";
				$.ajax({
					url:"action.php",
					method:"post",
					data:{action:action,id:id},
					success:function(data)
					{
						$("#display_table_data").html(data);
					}
				});
			}
			$('#main_cat_id').change(function(){
				var id = $(this).val();
				display_items(id);
			});
		});
	</script>
</body>
</html>





