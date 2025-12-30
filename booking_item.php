<?php
include("connection.php");
if(isset($_POST["action"]))
{
	if($_POST["action"]=="booking_confirm")
	{
		$end_user_email = $_POST["user_email"];
		$statement = $conn->prepare("SELECT * FROM `orders` WHERE end_user_email = '$end_user_email' AND end_user_cart_status != 0");
		if($statement->execute())
		{
			
		}
		else
		{
			echo 'Something went wrong..';
		}
	}
}


?>