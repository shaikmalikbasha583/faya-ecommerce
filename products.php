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
		
		<link rel="stylesheet" type="text/css" href="css/style2.css">
		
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
				<div class="grid-container">
					<?php
						$Main_Cat_Id = $_GET['main_category_id'];
						include("connection.php");
						$sql = "SELECT * FROM `sub_categories` WHERE `main_cat_id`='$Main_Cat_Id' ORDER BY `Sub_Cat_Name` ASC ";
						$statement = $conn->prepare($sql);
						if($statement->execute())
						{
							$r = $statement->fetchAll();
							if($statement->rowCount() > 0)
							{
								foreach($r as $row)
								{
						?>

					<a href="item.php?id=<?php echo "".$row['id']; ?>" data-name="<?php echo "".$row['id']; ?>" class="selected_item" id="<?php echo "".$row['id']; ?>">
						<div class="grid-item">
							<div class="grid-icon">
								<img src="admin/<?php echo "".$row['Sub_Cat_Path']; ?>" width="100%" height="100%">
							</div>
							<div class="grid-name">
								<p class="grid-name-para" id="<?php echo "".$row['id']; ?>" align="center"><?php echo "".$row['Sub_Cat_Name']; ?></p>
							</div>
						</div>
					</a>

						<?php

								}
							}
							else
							{
								echo'<script type="text/javascript">alert("No data Found");</script>';
							}

						}
							
							
					?>	
				</div>
			</div>   <!---- Main Section closes here  ----->
    	</div>	<!---- Container ( Main ) closes here  ----->

    	<div class="bottomFixedDivision" id="bottomFixedDivision">
    		<?php include("bottomFixedDivision.php"); ?>
    	</div>


      <!--JavaScript at end of body for optimized loading-->
      <script type="text/javascript" src="js/jquery.min.js"></script>
      <script type="text/javascript" src="js/root.js"></script>
      <script type="text/javascript" src="js/materialize.min.js"></script>
      <script type="text/javascript">
      	$(document).ready(function(){
      		$(".selected_item").attr("href", "https://www.w3schools.com/jquery/");
      	});
      </script>
    </body>
  </html>