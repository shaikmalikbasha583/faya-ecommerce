<?php
	session_start();
	$shopping_cart_href = "";
	if(!isset($_SESSION["email"]))
	{		
		$link = '
		<li><a href="login.php" id="login_pop_up" class="tooltipped" data-position="left" data-tooltip="Please Login into your Account.." ><i class="material-icons" style="color: blue;margin-right:0px;">logout</i></a></li>
		';
		$shopping_cart_href = 'href="login.php"';
	}
	else
	{
		$link = '';
		$shopping_cart_href = 'href="mycart.php"';
	}
?>