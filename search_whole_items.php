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
			.caption > h4 {
				color: black;
				font-weight: bold;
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
    	<div class="container" style="margin-top: 60px;margin-bottom: 40px;background-color: #fff;">
    		  <nav class="purple darken-4">
			    <div class="nav-wrapper">
			      <form>
			        <div class="input-field">
			          <input id="search" type="search" required>
			          <label class="label-icon" for="search"><i class="material-icons">search</i></label>
			          <i class="material-icons">close</i>
			        </div>
			      </form>
			    </div>
			  </nav>
			  <div id="ResultItems" style="background-color: #fff;"></div>

			  <div class="row"><div class="col s12">			  		
			  		<div align="center"><h3 id="alerting" class="red-text"></h3></div>
			  </div></div>
			  
    	</div>	<!---- Container ( Main ) closes here  ----->

    	<div class="bottomFixedDivision" id="bottomFixedDivision">
    		<?php include("bottomFixedDivision.php"); ?>
    	</div>
<!-- All Modals are come here -->

      <!--JavaScript at end of body for optimized loading-->
      <script type="text/javascript" src="js/jquery.min.js"></script>
      <script type="text/javascript" src="js/root.js"></script>
      <script type="text/javascript" src="js/materialize.min.js"></script>
      <script type="text/javascript">
      	$(document).ready(function(){
      		$('#search_data').keyup(function(){
				var text = $(this).val();
				if(text!=''){
					$.ajax({
						url:"action_search.php",
						method:"POST",
						data:{text:text},
						dataType:"text",
						success:function(data){
							$('#ResultItems').html(data);
						}
					});
				}else{
					$('#alerting').text("Please Enter Somethng");				
				}
			});
      	});
      </script>
    </body>
  </html>