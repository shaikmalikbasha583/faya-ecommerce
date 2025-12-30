<?php
include("connection.php");
if(isset($_POST["action"]))
{
	if($_POST["action"]=="fetch")
	{
		$output = "";
		$output.='
			<table class="table table-bordered" align="center">
				<thead>
					<tr>
						<td align="center"><b>Agent Name</b></td>
						<td align="center"><b>Agent EmailID</b></td>
						<td align="center"><b>Agent Mobile</b></td>
						<td align="center"><b>Agent Shop Name</b></td>
						<td align="center"><b>Agent Shop Address</b></td>
						<td align="center"><b>Action</b></td>
					</tr>
				</thead>
				<tbody>				
			';
		$sql = "SELECT * FROM `producer` ";
		$statement = $conn->prepare($sql);
		if($statement->execute())
		{
			if($statement->rowCount() > 0)
			{
				$result = $statement->fetchAll();
				foreach($result as $row)
				{
					if($row['agent_status']==NULL)
					{
						$output .= '
							<tr>
								<td align="center">'.$row['agent_name'].'</td>
								<td align="center">'.$row['agent_email'].'</td>
								<td align="center">'.$row['agent_mobile'].'</td>
								<td align="center">'.$row['agent_shop_name'].'</td>
								<td align="center">'.$row['agent_address'].'</td>
								<td align="center" width="20%"><a href="" data-name="'.$row['agent_id'].'" id='.$row['agent_id'].' class="btn btn-success btn-sm accept">Accept</a>&nbsp;/&nbsp;<a href="" data-name="'.$row['agent_id'].'"  id='.$row['agent_id'].' class="btn btn-danger btn-sm reject">Reject</a></td>
							</tr>
						';
					}						
				}				
			}
			else
			{
				$output .='<tr><td colspan="6" align="center"><h1 class="text text-danger">No Data Found</h1></td></tr>';
			}
		}
		echo $output;
	}
	else if($_POST["action"]=="accept")
	{
		$id = $_POST["id"];
		$query = "UPDATE `producer` SET `agent_status`= 1 WHERE `agent_id` = '$id'";
		$s = $conn->prepare($query);
		if($s->execute())
		{
			echo '<script type="text/javascript">alert("Successfully Accepted...");</script>';
		}
		else
		{
			echo '<script type="text/javascript">alert("Something went wrong...");</script>';
		}
	}
	else if($_POST["action"]=="reject")
	{
		$id = $_POST["id"];
		$query = "UPDATE `producer` SET `agent_status`= 0 WHERE `agent_id` = '$id'";
		$s = $conn->prepare($query);
		if($s->execute())
		{
			echo '<script type="text/javascript">alert("Successfully Rejected...");</script>';
		}
		else
		{
			echo '<script type="text/javascript">alert("Something went wrong...");</script>';
		}
	}
}


?>