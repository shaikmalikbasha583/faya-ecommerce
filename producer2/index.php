<?php

include("connection.php");
if(isset($_POST["submit"])){
	$username = $_POST["email"];
	$password = $_POST["password"];
	$query = "SELECT * FROM producer WHERE agent_username = '$username' AND agent_status = 1 ";
	$statement = $conn->prepare($query);
	if($statement->execute())
	{
		if($statement->rowCount($query) > 0)
		{
			
			$r = $statement->fetch();
			if($password == $r['agent_password'])	
			{
				session_start();
				$_SESSION['email'] = $r['agent_email'];
				$_SESSION['name'] = $r['agent_name'];
				header('location:home.php');
			}
			else
			{
				echo "<script>alert('wrong password')</script>";
			}

		}
		else
		{
			echo "<script>alert('No such Email Found.Please provide proper email ID')</script>";
		}
	}
	else
	{
		echo "<script>alert('Something went wrong...')</script>";
	}
}



?>
<!DOCTYPE html>
<html>
<head>
	<title>FAYA || Producer Page</title>
	<meta charset="utf-8">

	<meta content="IE=edge" http-equiv="x-ua-compatible">

	<meta content="initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no" name="viewport">

	<meta content="yes" name="apple-mobile-web-app-capable">

	<meta content="yes" name="apple-touch-fullscreen">

	<link rel="shortcut icon" href="images/favicon.jpg">
	
	<link rel="stylesheet" type="text/css" href="css/indexStyleSheet.css">
</head>
<body>
<div class="container">
	<div class="loginbox">
		<img src="images/logo.jpg" class="logo">
		<h3>Producer Login</h3>
		<form method="POST" action="">
			<input type="email" name="email" placeholder="Enter your Email ID Here...">
			<input type="password" name="password" placeholder="Enter your Password Here..">
			<div align="center">
				<input type="submit" name="submit"  class="submitButton" value="Login">
				<input type="reset" value="Reset"  class="resetButton">
			</div>
		</form>
		<a href="#" >Forget your password ?</a>
		<br><br>
		<div align="center">
			<p><i>Developed by</i></p><a href="#"  class="ref">SHAIK MALIK BASHA</a>
			<!--<p>&copy; 2019 by BITS - Kurnool</p> -->
		</div>	
	</div>
</div>
</body>
</html>