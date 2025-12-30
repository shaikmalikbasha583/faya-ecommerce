<?php
include("connection.php");
if(isset($_POST["action"]))
{
	if($_POST["action"]=="add_to_cart")
	{
		$end_user_email = $_POST["email"];
		$item_id = $_POST["id"];
		$sql1 = "SELECT * FROM `items` WHERE item_id = '$item_id'";
		$s = $conn->prepare($sql1);
		$s->execute();
		$r = $s->fetch();
		$product_name = $r['item_Name'];
		$product_price = $r['item_price'];
		$product_min_quantity = $r['item_min_quantity'];
		$path = $r["item_img_one"];
		$agent_id = $r['agent_id'];
		$agent_name = $r['agent_name'];
		$agent_email = $r['agent_email'];
		$agent_mobile = 1234567890;
		$agent_shop_address = $r['agent_shop_address'];
		$sql2 = "SELECT * FROM `user_details` WHERE user_email_id = '$end_user_email'";
		$s1 = $conn->prepare($sql2);
		$s1->execute();
		$row = $s1->fetch();
		$user_id = $row['user_id'];
		$user_full_name = $row['user_full_name'];
		$user_email_id = $row['user_email_id'];
		$user_mobile = $row['user_mobile'];
		$end_user_address = $row['user_address'];
		$query = "INSERT INTO `orders`(`end_user_id`, `end_user_name`, `end_user_email`, `end_user_address`, `end_user_mobile`, `end_user_cart_status`, `product_id`, `product_name`,`product_icon`, `product_price`, `product_min_quantity`, `agent_id`, `agent_name`, `agent_mobile`, `agent_address`, `order_status`) VALUES ('$user_id','$user_full_name','$user_email_id','$end_user_address','$user_mobile',1,'$item_id','$product_name','$path','$product_price','$product_min_quantity','$agent_id','$agent_name','$agent_mobile','$agent_shop_address',0)";
		$statement = $conn->prepare($query);
		if($statement->execute())
		{
			echo'<script type="text/javascript">alert("Successfully Added to Your cart");</script>';
		}
		else
		{
			echo'<script type="text/javascript">alert("Something went wrong..");</script>';
		}

	}
}

?>