<?php include("sessionConfirm.php");?>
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
		<style type="text/css">
			
            .heading_about
            {
                text-align: center;
                font-weight: bold;
                font-family: 'Times New Roman';
                font-size: 40px;
                color: purple;
            }
		</style>
    </head>
    <body>

    	<div class="topFixedDivision" id="topFixedDivision">
    		<?php include("topFixedDivision.php"); ?>
    	</div>


    	<div class="sidebar-menu">
    		<?php include("sidebar_links.php"); ?>
    	</div>    
    	<div class="container" style="margin-top: 60px;margin-bottom: 40px;background-color: #fff; ">
            <h1 class="heading_about">Your Orders</h1>
    		<?php
    			include("connection.php");
    			$end_user_email = $_SESSION["email"];
    			$statement = $conn->prepare("SELECT * FROM `orders` WHERE end_user_email = '$end_user_email' AND end_user_cart_status != 0 AND order_status = 1");
    			$statement->execute();
    			$item_total = $total = 0;
    			if($statement->rowCount() > 0)
    			{
    				$result = $statement->fetchAll();
    				foreach($result as $row)
    				{
    					$item_total = $row["product_price"] * $row["product_min_quantity"];
						$total = $total + $item_total;
    					echo'
    					<div class="row">
							<div class="col s3" align="center">
								<img src="producer/'.$row["product_icon"].'" width="50" height="50">
							</div>
							<div class="col s9">
								Item Name : '.$row["product_name"].'<hr style="padding: 0px;margin:0px;color:#ccc;">
								Min Qty : '.$row["product_min_quantity"].' pcs X '.$row["product_price"].'= <font color="red">'.$item_total.'</font> Rs.
							</div>
						</div><hr>
    					';
    				}
    			}
    		?>
    	</div>	<!---- Container ( Main ) closes here  ----->

    	<div class="bottomFixedDivision" id="bottomFixedDivision">
    		<?php include("bottomFixedDivision.php"); ?>
    	</div>
<!-- All Modals are come here -->

      <!--JavaScript at end of body for optimized loading-->
      <script type="text/javascript" src="js/jquery.min.js"></script>
      <script type="text/javascript" src="js/root.js"></script>
      <script type="text/javascript" src="js/materialize.min.js"></script>
    </body>
  </html>