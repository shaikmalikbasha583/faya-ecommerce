<?php
include("connection.php");
include("sessionConfirm.php");
if(isset($_GET["item_id"]))
	$item_id = $_GET["item_id"];	
else 
	$item_id = "";
//session_start();
if(!isset($_SESSION["email"]))
{
	header("Location:login.php");
}
$user_email = $_SESSION["email"];
$statement = $conn->prepare("SELECT * FROM users WHERE user_email = '$user_email'");
$statement->execute();
$r = $statement->fetch();
$address = $r['user_address'];

?>

<!DOCTYPE html>
  <html>
	<head>
		<title>Faya | India's Fastest Trading Business</title>
		
		<meta charset="utf-8">
		
		<meta content="IE=edge" http-equiv="x-ua-compatible">
		
		<meta content="initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no" name="viewport">
		
		<meta content="yes" name="apple-mobile-web-app-capable">
		
		<meta content="yes" name="apple-touch-fullscreen">
		
		<link rel="shortcut icon" href="images/favicon.jpg">
		
		<link rel="stylesheet" type="text/css" href="css/commonStyle.css">
		
		<link rel="stylesheet" type="text/css" href="css/style.css">
		
		<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
		
		<link type="text/css" rel="stylesheet" href="css/materialize.min.css" media="screen,projection"/>
		
		<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
		
	</head>
	<body>

		<div class="topFixedDivision" id="topFixedDivision">
			<?php include("topFixedDivision.php"); ?>
		</div>

		<div class="sidebar-menu">
			<?php include("sidebar_links.php"); ?>
		</div>
		<!-- Container Starts -->
		<div class="container" style="margin-top: 60px;background-color: #fff;border-radius: 10px;">
			<div id="mainContent">
				<div align="center">
					<span style="color: green;font-weight: bold;font-family: 'Times New Roman';font-size: 40px;">Your Cart</span>
				</div>
				<div id="output">
					
				</div>
				<div id="booking_result"></div>
				<div id="pushUp"></div>

			</div>
		</div>
		<!-- Container Ends -->
		<div class="bottomFixedDivision" id="bottomFixedDivision">
			<?php include("bottomFixedDivision.php"); ?>
		</div>

	  <!--JavaScript at end of body for optimized loading-->
	  <script type="text/javascript" src="js/jquery.min.js"></script>
	  <script type="text/javascript" src="js/root.js"></script>
	  <script type="text/javascript" src="js/materialize.min.js"></script>
	  <script type="text/javascript">
		$(document).ready(function(){

			load_cart_details();
			$(document).on('click','#booking_btn',function(){
				if($("#shipping_address").val()!="")
				{
					var action = "booking_confirm";
					var user_email = '<?php echo$user_email; ?>' ;
					var address = $('#shipping_address').val();
					$.ajax({
						url:"cart_fetch.php",
						method:"post",
						data:{action:action,user_email:user_email,address:address},
						success:function(data)
						{
							$("#booking_result").html(data);
						}
					});
				}
				else
				{
					alert("Please fill your Shipping Address..");
				}
			});
			$(document).on('click','.delete-btn',function(){
				var id = $(this).data("name");
				var action = "update";
				var user_email = '<?php echo$user_email; ?>' ;
				if(confirm("Are you sure want Remove this Item .?"))
				{
					$.ajax({
						url:"cart_fetch.php",
						method:"post",
						data:{action:action,id:id},
						success:function(data)
						{
							$('#pushUp').html(data);
							load_cart_details();
						}
					});
				}	      			
			});

			function load_cart_details()
			{
				var action = "fetch";
				var user_email = '<?php echo$user_email; ?>' ;
				$.ajax({
					url:"cart_fetch.php",
					method:"post",
					data:{action:action,user_email:user_email},
					success:function(data)
					{
						$('#output').html(data);
					}
				});
			}
		});
	  </script>
  </html>