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
    		<div class="HamburgerIcon">
    			<a href="#" data-target="slide-out" id="menu-icon" class="sidenav-trigger"><i class="material-icons" id="menu-icon-color">menu</i></a>
    		</div>
			<div class="app-name" align="center" style="margin-top: 3px;">
				<img src="images/favicon.jpg" width="90" height="75" class="responsive-img"/>				
			</div>
    		<div class="OtherOptions">
    			<ul>
    				<li><a href="#"><i class="material-icons" style="color: blue;">shopping_cart</i></a></li>
    			</ul>
    		</div>
    	</div>
    	<div class="sidebar-menu">
    		<?php include("sidebar_links.php"); ?>
    	</div>    
    	<div class="container-fluid" style="margin-top: 55px;margin-bottom: 40px;background-color: #fff;">
    		
			<div id="mainContent">
				<!---- Main Section Goes here  ----->
				<div class="row">
					<div class="col s2">Division 1</div>
					<div class="col s8">Division 2</div>
					<div class="col s2">Division 3</div>
				</div>
			</div>   <!---- Main Section closes here  ----->
    	</div>	<!---- Container ( Main ) closes here  ----->

    	<div class="bottomFixedDivision" id="bottomFixedDivision">
    		<div class="container-fluid">
    			<ul class="tabs tabs-fixed-width tab-demo z-depth-1">
				    <li class="tab"><a class="active" href="#"><i class="material-icons small" style="color: #000;">home</i></a></li>
				    <li class="tab"><a href="#"><i class="material-icons small" style="color: #000;">search</i></a></li>
				    <li class="tab"><a href="#"><i class="material-icons small" style="color: #000;">notifications</i></a></li>
				    <li class="tab"><a href="#"><i class="material-icons small" style="color: #000;">settings_applications</i></li>
				</ul>
    		</div>			  
    	</div>

      <!--JavaScript at end of body for optimized loading-->
      <script type="text/javascript" src="js/jquery.min.js"></script>
      <script type="text/javascript" src="js/root.js"></script>
      <script type="text/javascript" src="js/materialize.min.js"></script>
    </body>
  </html>