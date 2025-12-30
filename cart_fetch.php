<?php
include("connection.php");
if(isset($_POST["action"]))
{
	if($_POST["action"] == "fetch")
	{
		$output = '';
		$item_total = $total = 0;
		$end_user_email = $_POST["user_email"];
		//echo $end_user_email;
		$statement = $conn->prepare("SELECT * FROM `orders` WHERE end_user_email = '$end_user_email' AND end_user_cart_status != 0 AND order_status = 0");
		if($statement->execute())
		{
			if($statement->rowCount() > 0)
			{
				$result = $statement->fetchAll();
				foreach($result as $row)
				{
					$item_total = $row["product_price"] * $row["product_min_quantity"];
					$total = $total + $item_total;
					$Address = $row["end_user_address"];
					$output.='
						<div class="row" style="border-bottom: 2px solid #ccc;">
							<div class="col s2" align="center">
								<img src="producer/'.$row["product_icon"].'" width="50" height="50">
							</div>
							<div class="col s8">
								Item Name : '.$row["product_name"].'<hr style="padding: 0px;margin:0px;color:#ccc;">
								Min Qty : '.$row["product_min_quantity"].' pcs X '.$row["product_price"].'= <font color="red">'.$item_total.'</font> Rs.
							</div>
							<div class="col s2" align="center">
								<i class="material-icons delete-btn medium tooltipped" data-name="'.$row["order_id"].'" style="cursor: pointer;" data-position="left" data-tooltip="Remove this Item ?" title="Remove this Item ?">delete</i>
							</div>
						</div>
					';
				}
				$output.='
    			<div class="container">
	    			<div class="row">
						<div class="col s12">
						  <p><b>Confirm Your Address:</b></p>
						</div>
						<div class="input-field col s12">
						  <textarea id="shipping_address" name="shipping_address" >'.$Address.'
						  </textarea>
						</div>
					</div>
    				<div class="row" align="center" style="margin-top:0px;margin-bottom:0px;">
    					<div class="col s12" align="center">
    						<h4>Total :'.$total.' Rs. </h4>
    					</div>
    				</div>
    				<div class="row" align="center" style="margin-top:0px;margin-bottom:0px;">
    					<div class="col s12" align="center">
    						<a href="" id="booking_btn" class="btn-small waves-effect waves-light indigo darken-4">Confirm</a>
    					</div>
    				</div>
    			</div><br>
				';
			}
			else
			{
				$output .='
					<div class="row">
						<div class="col s12" align="center">
							<font color="blue">Your cart is Empty.</font><br>
							<a href="index.php">Continue Shopping! Please Click Here..</a>
						</div>
					</div>
				';
			}

		}
		else
		{
			$output.='
				<div class="row">
					<div class="col s12" align="center">
						<font color="red">Something went wrong.Please contact to Developer.</font>
					</div>
				</div>
			';
		}
		echo $output;
	}
	if($_POST["action"]=="update")
	{
		$id = $_POST["id"];
		$statement = $conn->prepare("UPDATE orders SET end_user_cart_status = 0 WHERE order_id = '$id'");
		if($statement->execute())
		{
			echo '<script type="text/javascript">alert("Successfully Deleted..");</script>';
		}
		else
		{
			echo'<script type="text/javascript">alert("Something went wrong.Please contact to Developer.");</script>';
		}
	}
	if($_POST["action"]=="booking_confirm")
	{
		$end_user_email = $_POST["user_email"];
		$address = $_POST["address"];
		//$resultOutput = "";
		$statement = $conn->prepare("UPDATE `orders` SET order_status = 1,end_user_address = '$address' WHERE end_user_email = '$end_user_email' AND end_user_cart_status != 0");
		if($statement->execute())
		{
			echo '<script type="text/javascript">alert("Successfully Booked..");</script>';
			echo "Successfully Booked.....";
		}
		else
		{
			echo '<script type="text/javascript">alert("Something went wrong..");</script>';
		}
	}
}

?>