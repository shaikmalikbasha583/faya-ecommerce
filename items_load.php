<?php
include("connection.php");
$cart_link = "";
$buy_now_link = "";
$user_session_email = "";
session_start();
if(!isset($_SESSION["email"]))
{
	$cart_link = $buy_now_link = ' href="login.php" ';

}
else
{
	$cart_link = ' id = "add_to_cart" ';
	$buy_now_link = "";
	$user_session_email = '<input type="hidden" id="end_user_email" value="'.$_SESSION["email"].'">';
}
if(isset($_POST["min_price"]) AND isset($_POST["max_price"]))
{
	$min_price = $_POST["min_price"];
	$max_price = $_POST["max_price"];
	$id = $_POST["id"];
	$output = '<div class="row">';
	$query = "SELECT * FROM `items` WHERE `sub_cat_id` = '$id' AND item_price BETWEEN '$min_price' AND '$max_price' ORDER BY `item_price` ASC ";
	$statement = $conn->prepare($query);
	if($statement->execute())
	{
		if($statement->rowCount() > 0)
		{
			$result = $statement->fetchAll();
			foreach($result as $row)
			{
				$output.='
				<div class="col s12 m6 l3">
					<div class="card sticky-action medium">
						<div class="card-image waves-effect waves-block waves-light">
							<img class="activator" src="producer/'.$row["item_img_one"].'" width="100%" height="100%">
						</div>
						<div class="card-content">
							<span class="card-title activator grey-text text-darken-4"><b>Amount : <font color="blue" id="total_amount">'.$row["item_price"].'</font> Rs. <font style="font-size:12px;color:brown;font-weight:bold;"> per piece</font></b>
							<i class="material-icons right">more_vert</i></span>
							<div class="row">
								<div class="col s6">
									<span style="font-size:15px;margin-top:0px;" align="left"><b>Min.Qty: &nbsp;<font color="blue">'.$row["item_min_quantity"].'</font></b></span>
								</div>							
							</div>
						</div>
						<div class="card-action">
							<div class="row" style="margin:0px;padding: 0px;">
								<div class="col s6" align="center" style="margin:0px;padding: 0px;">
									<a '.$cart_link.'class="green-text" style="cursor: pointer;" data-name="'.$row['item_id'].'"><b>Add to Cart</b></a>'.$user_session_email.'		
								</div>		
								<div class="col s6" align="center" style="margin:0px;padding: 0px;">
									<a '.$cart_link.' class="#c6ff00-text" id="buy_now" style="cursor: pointer;" data-name="'.$row['item_id'].'"><b>Buy Now !</b></a>
								</div>		
							</div>	
						</div>
						<div class="card-reveal">
							<span class="card-title grey-text text-darken-4">Item Details (<b> '.$row["item_Name"].'</b> ) : <i class="material-icons right">close</i></span>
							<b>Alternate Images :</b><br>
							<div class="row">
								<div class="col s6">
									<img height="150" width="100%" class="materialboxed" src="producer/'.$row["item_img_two"].'"/>
								</div>
								<div class="col s6">
									<img height="150" width="100%" class="materialboxed" src="producer/'.$row["item_img_three"].'"/>
								</div>
							</div>
							<b>Item Description : </b>
							<div class="row">
								<div class="col s12">
									<p>'.$row["Description"].'</p>
								</div>
							</div>
							<b>Item Specifications : </b>
							<div class="row">
								<div class="col s12">
									<p>'.$row["Specification"].'</p>
								</div>
							</div><!--
							<hr>							
							<div class="row" style="margin:0px;padding:0px;">
								<div class="col s12">
									<h3>Total : 123</h3>
								</div>
							</div>-->
						</div>
					</div>
				</div>
				';
			}
		}
		else
		{
			$output .='<div class="col s12"><h1 align="center" class="red-text">No products Available.</h1></div><br><div align="center"><a href="index.php" class="btn blue">Go to Home&nbsp; <i class="material-icons big">home</i></a></div><br></div>';
		}
	}
	else
	{
		echo'<h1 align="center" class="text-red">Something went wrong.</h1>';
	}
	echo $output;
}

?>