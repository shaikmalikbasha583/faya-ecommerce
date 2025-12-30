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

  <link rel="stylesheet" type="text/css" href="css/mystyle.css">

  <link rel="stylesheet" type="text/css" href="css/bootstrap.css">

  <link rel="shortcut icon" href="images/favicon.jpg">

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">  

  <script type="text/javascript" src="js/jquery.min.js"></script>

  <script type="text/javascript" src="js/bootstrap.min.js"></script>

  <style type="text/css">
    <?php include("customStyle.php"); ?>
  </style>

</head>
<body>
<div class="top-bar">
    <div class="container-fluid">
      <div class="navbar-header">
        <a class="navbar-brand" href="home.php">FAYA - India's Fasting Trading Business</a>
      </div>
      <div class="navbar-left-panel"> 
        <ul>
          <li><a href="logout.php"><i class="glyphicon glyphicon-log-in"></i>&nbsp;&nbsp;&nbsp;Logout</a></li>
          <li><a href=""><i class="glyphicon glyphicon-bell"></i>&nbsp;&nbsp;&nbsp;Notifications</a></li>
          <li><a href="home.php"><i class="glyphicon glyphicon-home"></i>&nbsp;&nbsp;&nbsp;Home</a></li>
        </ul>
      </div>
    </div>
  </div>
<div class="left-panel">
    <div class="brand-logo" align="center">
      <img src="images/logo.jpg" class="img img-thumbnail" width="100%" height="100%">
    </div>
    <div class="list-items">
      <?php include("sidebar_links.php"); ?>
    </div>
</div>
<div class="right-panel">
  <div class="row">
    <div class="col col-sm-12">
      <div align="center">
        <h1 class="text" style="font-family:  'Times New Roman';color: purple;">Welcome to <span class="text text-info" style="font-weight: bold;font-size: 40px;">FAYA</span>
          <br><span style="color: green;">India's Fastest Trading Business</span>
        </h1>
        <img src="images/logo.jpg" width="500" height="500" class="img img-bordered" />        
      </div>
    </div>
  </div>      
</div>

<!-- Javascript Files -->
	<script type="text/javascript" src="js/jquery.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
</body>
</html>