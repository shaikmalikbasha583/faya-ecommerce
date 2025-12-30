<?php
include("connection.php");
include("sessionConfirm.php");
$msg = "";
if(isset($_POST["login"]))
{
	$old_email = $_POST["old_email"];
	$old_password = $_POST["old_password"];
	$q = "SELECT * FROM user_details WHERE user_email_id = '$old_email' OR user_mobile = '$old_email'";
	$s = $conn->prepare($q);
	if($s->execute())
	{
		$r = $s->fetch();
		if(password_verify($old_password, $r['user_password']))
		{
			echo'<script type="text/javascript">alert("Login Successfull.Happy Shopping!!");</script>';
			//session_start();
			$_SESSION["email"] = $r["user_email_id"];
			$_SESSION["mobile"] = $r["user_mobile"];
			//PrimaryOrderData($_SESSION["email"],$_SESSION["mobile"]);
			header("Location:index.php");
			//echo'<script type="text/javascript">alert("'.$item_id.'");</script>';
		}
		else
		{
			echo'<script type="text/javascript">alert("Wrong Password! Please try Again.");</script>';
		}

	}
	else
	{
		echo'<script type="text/javascript">alert("This Email already Exists.");</script>';
	}
}
if(isset($_POST["register"]))
{
	$new_name = $_POST["new_name"];
	$new_email = $_POST["new_email"];
	$new_mobile = $_POST["new_mobile"];
	$new_password = $_POST["new_password"];
	$confirm_new_password = $_POST["confirm_new_password"];
	$address = $_POST["shipping_address"];
	if($new_password!=$confirm_new_password)
	{
		$msg='<span style="color: blue;font-weight: bold;">Both passwords mis-match</span>';
	}
	else
	{
		$pass = password_hash($new_password, PASSWORD_DEFAULT);
		$query = "INSERT INTO `user_details`(`user_full_name`, `user_email_id`, `user_mobile`, `user_password` , `user_address`) VALUES ('$new_name','$new_email','$new_mobile','$pass','$address')";
		$statement = $conn->prepare($query);
		if($statement->execute())
		{
			$msg = '<span style="color: green;font-weight: bold;">Thanks for your Registration.<br>Enjoy your Shopping</span>';
			echo'<script type="text/javascript">alert("Registration successfull..");</script>';
		}
		else
		{
			$msg = '<span style="color: red;font-weight: bold;">Sorry for this registration.Please try again later.</span>';
		}
	}
}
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
    	<div class="container" style="margin-top: 60px;background: #fff;border-radius: 10px;">
    		<div class="row">
    			<h4 style="color:darkblue;font-weight: bold;font-family: 'Times New Roman';" align="center">SignIn / SignUp</h4>
    			<ul class="tabs tabs-fixed-width tab-demo z-depth-1">
    				<li class="tab"><a href="#loginBox" class="green-text"><b>Log In</b></a></li>
    				<li class="tab"><a href="#signUpBox" class="blue-text"><b>SignUP</b></a></li>
    			</ul>
    			<div id="loginBox" class="col s12">
    				<form class="col s12" method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
	    				<div class="row">
	    					<div class="input-field col s12 m6 l6">
	    						<i class="material-icons prefix">email</i>
	    						<input id="icon_prefix" type="email" placeholder="Enter Your Email ID Here..." class="validate" name="old_email" id="old_email">
	    					</div>
	    					<div class="input-field col s12 m6 l6">
	    						<i class="material-icons prefix">lock</i>
	    						<input id="icon_prefix" type="password" placeholder="Enter Your Password Here..." class="validate" name="old_password" id="old_password">
	    					</div>
	    					<div class="input-field col s12 m6 l6" align="center">
	    						<button class="btn green waves-effect waves-light" type="submit" name="login" id="login">
	    							Log In ! <i class="material-icons">send</i>
	    						</button>
	    					</div>
	    				</div>
	    			</form>
    			</div>
    			<div id="signUpBox" class="col s12">
    				<form class="col s12" method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
    					<div class="row">
    						<div class="col s12" align="center"><h5>Please fill your Details ( All Fields )</h5><?php echo $msg;?>.</div>
	    					<div class="input-field col s12 m6 l6">
	    						<i class="material-icons prefix">account_circle</i>
	    						<input id="icon_prefix" type="text" placeholder="Enter Your Full Name.." class="validate" name="new_name" id="new_name" required>
	    					</div>
	    					<div class="input-field col s12 m6 l6">
	    						<i class="material-icons prefix">email</i>
	    						<input id="icon_prefix" type="email" placeholder="Enter Your EmailID.." class="validate" name="new_email" id="new_email" required>
	    					</div>
	    					<div class="input-field col s12">
	    						<i class="material-icons prefix">mode_edit</i>
							  <textarea id="shipping_address" name="shipping_address" class="materialize-textarea" placeholder="Shipping Address">
							  </textarea>
							  <label for="shipping_address">Shipping Address</label>
							</div>
	    					<div class="input-field col s12 m6 l6">
	    						<i class="material-icons prefix">phone</i>
	    						<input id="icon_prefix" type="number" placeholder="Enter Your EmailID.." class="validate" name="new_mobile" id="new_mobile" required>
	    					</div>
	    					<div class="input-field col s12 m6 l6">
	    						<i class="material-icons prefix">lock</i>
	    						<input id="icon_prefix" type="password" placeholder="Enter Your New Password.." class="validate" name="new_password" id="new_password" required>
	    					</div>
	    					<div class="input-field col s12 m6 l6">
	    						<i class="material-icons prefix">lock</i>
	    						<input id="icon_prefix" type="password" placeholder="Re - Enter Your Password.." class="validate" name="confirm_new_password" id="confirm_new_password" required>
	    					</div>
	    					<div class="input-field col s12" align="center">
	    						<input type="submit" name="register" id="register" value="Register" class="btn blue">
	    					</div>
	    				</div>
    				</form>	    				
    			</div>
	    			
    		</div>
    		
    	</div>
	   <div class="bottomFixedDivision" id="bottomFixedDivision">
    		<?php include("bottomFixedDivision.php"); ?>
    	</div>
<!-- All Modals are come here -->

      <!--JavaScript at end of body for optimized loading-->
      <script type="text/javascript" src="js/jquery.min.js"></script>
      <script type="text/javascript" src="js/root.js"></script>
      <script type="text/javascript" src="js/materialize.min.js"></script>
    </body>
    <?php
    /*function PrimaryOrderData($email,$mobile)
    {
    	$sql = ""
    }*/
    ?> 
  </html>