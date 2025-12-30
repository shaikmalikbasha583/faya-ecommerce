<?php
$id = $_GET["id"];
include("connection.php");
include("sessionConfirm.php");
$q = "SELECT * FROM `sub_categories` WHERE `id` = '$id'";
$s = $conn->prepare($q);
$s->execute();
$r = $s->fetch();
$min_price = $r["min_price"];
$max_price = $r["max_price"];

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

		<script type="text/javascript" src="js/jquery.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.jpg">
		
		<link rel="stylesheet" type="text/css" href="css/commonStyle.css">
		
		<link rel="stylesheet" type="text/css" href="css/style.css">

		<link rel="stylesheet" type="text/css" href="https://materializecss.com/extras/noUiSlider/nouislider.css">
		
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
    	<div class="container-fluid" style="margin-top: 55px;margin-bottom: 40px;background-color: #fff;">

			<div id="mainContent">
				<!---- Main Section Goes here  ----->
				<div class="container" id="price-range-slider">
					<div class="row">
						<div class="col s5 small">
							<p style="font-weight: bold;font-family: 'Times New Roman';">Min. Price</p>
							<input type="text" name="min" id="mini_price" class="validate" value="<?php echo $min_price; ?>">
						</div>
						<div class="col s5 small">
							<p style="font-weight: bold;font-family: 'Times New Roman';">Max. Price</p>
							<input type="text" name="max" id="maxi_price" class="validate" value="<?php echo $max_price; ?>">
						</div>
						<div class="col s2 small" style="margin-top: 40px;">
							<div align="left">
								<button class="btn waves-effect waves-block waves-light">Apply</button>
							</div>
						</div>
					</div>
				</div>	
				<div id="display_items">
					<!-- Results goes here -->
				</div>		
			</div>   <!---- Main Section closes here  ----->

    	</div>	<!---- Container ( Main ) closes here  ----->
    	
    	<div class="bottomFixedDivision" id="bottomFixedDivision">
    		<?php include("bottomFixedDivision.php"); ?>
    	</div>

<div id="status"></div>
      <!--JavaScript at end of body for optimized loading-->

      <script type="text/javascript" src="js/root.js"></script>
      <script type="text/javascript" src="js/materialize.min.js"></script>      
      <script type="text/javascript">
      	$(document).ready(function(){
          
      		load_item_details(<?php echo $min_price; ?> , <?php echo $max_price; ?>);

      		function load_item_details(min_price,max_price)
      		{
     			var id = <?php echo$id; ?>;
      			$.ajax({
      				url:"items_load.php",
      				method:"POST",
      				data:{min_price:min_price,max_price:max_price,id:id},
      				success:function(data){
      					$("#display_items").html(data);
      				}
      			});
      		}
      		$(document).on('change','#mini_price',function(){
      			var min = $("#mini_price").val();
      			var max = $("#maxi_price").val();
				load_item_details(min,max);  				
      		});
      		$(document).on('change','#maxi_price',function(){
      			var min = $("#mini_price").val();
      			var max = $("#maxi_price").val();
				load_item_details(min,max);  				
      		});
      		$(document).on('click','#add_to_cart',function(){
      			var id = $(this).data("name");
      			var action = "add_to_cart";
            var email = $("#end_user_email").val();
            //alert("Id: "+id+" Action: "+action+" Email : "+email);
      			$.ajax({
      				url:"action.php",
      				method:"post",
      				data:{id:id,action:action,email:email},
      				success:function(data)
      				{
      					$("#status").html(data);
      				} 
      			});
      		});
      	});
      </script>
    </body>
  </html>