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
    </head>
    <body>

    	<div class="topFixedDivision" id="topFixedDivision">
    		<?php include("topFixedDivision.php"); ?>
    	</div>

    	<div class="sidebar-menu">
    		<?php include("sidebar_links.php"); ?>
    	</div>    
    	<div class="container" style="margin-top: 60px;margin-bottom: 40px;background-color: #fff;">
    		<div id="mainContent">
    			<p style="text-align: center;font-family: serif;font-size: 20px;font-weight: bold;">Please provide your details below.</p>
    			<div class="row">
    				<form class="col s12" method="post" action="producer_request.php">
    					<div class="row">
    						<div class="input-field col s12">
    							<i class="material-icons prefix">account_circle</i>
          	<input id="icon_prefix" type="text" name="full_name" id="name" class="validate" required>
          	<label for="icon_prefix">Full Name</label>
    						</div>
    					</div>
    					<div class="row">
    						<div class="input-field col s12">
    							<i class="material-icons prefix">email</i>
          	<input id="icon_prefix" type="email" name="email" id="email" class="validate">
          	<label for="icon_prefix">Email ID</label>
    						</div>
    					</div>
    					<div class="row">
    						<div class="input-field col s12">
    							<i class="material-icons prefix">call</i>
          	<input id="icon_prefix" type="number" id="phone" name="phone" class="validate">
          	<label for="icon_prefix">Mobile Number</label>
    						</div>
    					</div>
    					<div class="row">
    						<div class="input-field col s12">
    							<i class="material-icons prefix">event_seat</i>
          	<input id="icon_prefix" type="text" name="shop_name" id="shop_name" class="validate">
          	<label for="icon_prefix">Shop Name</label>
    						</div>
    					</div>
    					<div class="row">
    						<div class="input-field col s12">
    							<i class="material-icons prefix">add_location</i>
          	<textarea id="textarea1" class="materialize-textarea" name="shop_address"></textarea>
          	<label for="textarea1">Full Address ( SHOP ADDRESS )</label>
    						</div>
    					</div>
    					<div class="row" style="z-index: 500px;">
    						<div class="input-field col s6" align="center">
    							<button class="btn waves-effect waves-light" type="submit" name="action">Submit Request<i class="material-icons right">send</i>
    						</div>
    						<div class="input-field col s6" align="center">
    							<button class="btn waves-effect red" type="submit" name="action">Cancel Request
    						</div>
    					</div>
    				</form>
    			</div>
    		</div>
			
			<?php
				include("connection.php");		
				if(isset($_POST["action"]))
				{
					$full_name = $_POST["full_name"];
					$shop_name = $_POST["shop_name"];
					$email = $_POST["email"];
					$number = $_POST["phone"];
					$shop_address = $_POST["shop_address"];
					$sql = "INSERT INTO `producer`(`agent_name`, `agent_email`, `agent_username`, `agent_password`, `agent_mobile`, `agent_shop_name`, `agent_address`,`agent_status`) VALUES ('$full_name','$email','$email','$email','$number','$shop_name','$shop_address', NULL)";
					$statement = $conn->prepare($sql);
					if($statement->execute())
					{
						echo'<script>alert("Thanks for your registration. Our Team will contact you soon...");</script>';
					}
					else
					{
						echo'
						<script>alert("Something went wrong. Please try again Later.");</script>
						';						
					}
				}
					
			?>
			
    	</div>	<!---- Container ( Main ) closes here  ----->

    	<div class="bottomFixedDivision" id="bottomFixedDivision">
    		<?php include("bottomFixedDivision.php"); ?>
    	</div>

      <!--JavaScript at end of body for optimized loading-->
      <script type="text/javascript" src="js/jquery.min.js"></script>
      <script type="text/javascript" src="js/root.js"></script>
      <script type="text/javascript" src="js/materialize.min.js"></script>
    </body>
  </html>