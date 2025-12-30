<?php
	include("connection.php");
	$email = $name = "";
	$link = "";
	if(!isset($_SESSION["email"]))
	{
		$email = $name = 'Login First';
	}
	else
	{
		$email = $_SESSION["email"];
		$statement = $conn->prepare("SELECT * FROM `user_details` WHERE user_email_id = '$email'");
		$statement->execute();
		$r = $statement->fetch();
		$name = $r["user_full_name"];
		$email = $r["user_email_id"];		
	}
?>
<ul id="slide-out" class="sidenav">
	<li>
		<div class="user-view">
			<div class="background">
				<img src="images/back1.jpeg">
			</div>
			 <a href="#user"><img class="circle" src="images/favicon.jpg"></a>
			 <a href="#name"><span class="white-text name"><?php echo''.$name;?></span></a>
			 <a href="#email"><span class="white-text email"><?php echo''.$email;?></span></a>
		</div>
	</li>
	<li><a href="index.php"><i class="material-icons">home</i>Home</a></li>
	<li><div class="divider"></div></li>
	<li><a href="your_orders.php"><i class="material-icons">event_available</i>Your Orders</a></li>
	<li><div class="divider"></div></li>
	<li><a href=""><i class="material-icons">event_busy</i>Your Returns</a></li>
	<li><div class="divider"></div></li>
	<li><a href="about_faya.php"><i class="material-icons">format_shapes</i>About Faya</a></li>
	<li><div class="divider"></div></li>
	<li><a href=""><i class="material-icons">payment</i>Rate Card</a></li>
	<li><div class="divider"></div></li>
	<li><a href="producer_request.php"><i class="material-icons">child_friendly</i>Sell on Faya</a></li>
	<li><div class="divider"></div></li>
	<li><a href=""><i class="material-icons">web</i>Terms of Use</a></li>
	<li><div class="divider"></div></li>
	<li><a href=""><i class="material-icons">chrome_reader_mode</i>Policies</a></li>
	<li><div class="divider"></div></li>
	<li><a href="support.php"><i class="material-icons">call</i>Support</a></li>
	<li><div class="divider"></div></li>
	<li><a href="logout.php"><i class="material-icons">logout</i>Logout</a></li>
	<li><div class="divider"></div></li><li></li>
	<div align="center" style="margin-top: 10px;">
		<i class="material-icons">android</i>&nbsp;&nbsp;&nbsp;<sup>App version</sup>
	</div>
</ul>