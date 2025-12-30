<?php
session_start();
include("connection.php");
if (!isset($_SESSION['email']) AND !isset($_SESSION['name']) )
{
	header('location:index.php');	
}
$producer_email = $_SESSION['email'];
$producer_name = $_SESSION['name'];
$query = " SELECT * FROM `producer` WHERE `agent_name` = '$producer_name' AND `agent_email` = '$producer_email'";
$s = $conn->prepare($query);
?>
<!DOCTYPE html>
<html>
<head>

	<title>Producer || Faya - The India's Fastest Trading Business</title>

	<meta charset="utf-8">

  	<meta name="viewport" content="width=device-width, initial-scale=1">

  	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">

	<link rel="shortcut icon" href="images/favicon.jpg">

</head>
<body>
<nav class="navbar navbar-inverse navbar-fixed" style="z-index: 1000;">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>                        
      </button>
      <a class="navbar-brand" href="home.php">Faya - The India's Fastest Trading Business</a>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav">
        <li class="active"><a href="home.php">Home</a></li>
        <li class="dropdown">
          <a class="dropdown-toggle" data-toggle="dropdown" href="#">Products <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="add_item.php">Add Products</a></li>
            <li><a href="view_items.php">View Uploaded Products</a></li>
          </ul>
        </li>
      </ul>
      <ul class="nav navbar-nav navbar-right">
        <li><a href="#"><span class="glyphicon glyphicon-user"></span> Sign Up</a></li>
        <li><a href="#"><span class="glyphicon glyphicon-log-in"></span> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<div style="background-color: #ccc;" class="container">
	<div align="center"><br>
		<div class="well">
			<h1 class="text" style="font-family:  'Times New Roman';color: purple;">Welcome to <span class="text text-info" style="font-weight: bold;font-size: 40px;">FAYA</span>
				<br><span style="color: green;">India's Fastest Trading Business</span>
			</h1>
			<img src="images/logo.jpg" width="500" height="500" class="img img-responsive" />
		</div>
	</div>
	
</div>

<!-- Javascript Files -->
	<script type="text/javascript" src="js/jquery.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
</body>
</html>