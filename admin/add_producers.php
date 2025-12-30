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
								<h3>Requested Producers</h3>
							</div>
							<div class="panel-body" id="output_table">
								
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

			load_table_data();

			function load_table_data()
			{
				var action = "fetch";
				$.ajax({
					url:"action_producer.php",
					method:"post",
					data:{action:action},
					success:function(data)
					{
						$("#output_table").html(data);
					}
				});
			}
			$(document).on('click','.accept',function(){
				var id = $(this).data("name");
				var action = "accept";
				if(confirm("Are you sure want to Accept this request ?"))
				{
					$.ajax({
						url:"action_producer.php",
						method:"post",
						data:{id:id,action:action},
						success:function(data)
						{
							load_table_data();
						}
					});
				}
			});
			$(document).on('click','.reject',function(){
				var id = $(this).data("name");
				var action = "reject";
				if(confirm("Are you sure want to Cancel this request ?"))
				{
					$.ajax({
						url:"action_producer.php",
						method:"post",
						data:{id:id,action:action},
						success:function(data)
						{
							load_table_data();
						}
					});
				}				
			});
		});
	</script>
</body>
</html>





