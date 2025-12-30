<?php
include("connection.php");
if(isset($_POST["action"]))
{
	if($_POST["action"]=="fetch")
	{
		$id = $_POST["id"];
		$output = "<tr>";
		$sql = "";
		if($id==0)
		{
			$sql = "SELECT * FROM sub_categories ";
		}
		else
		{
			$sql = "SELECT * FROM sub_categories WHERE main_cat_id = '$id' ";
		}
		$s = $conn->prepare($sql);
		if($s->execute())
		{
			if($s->rowCount() > 0)
			{
				$count = 0;
				$r = $s->fetchAll();
				foreach($r as $row)
				{
					$count+=1;
					$output.='
						<td align="center" >'.$count.'</td>
						<td align="center" ><b>'.$row['Sub_Cat_Name'].'</b></td>
						<td align="center" ><b>'.$row['min_price'].'</b></td>
						<td align="center" ><b>'.$row['max_price'].'</b></td>
						<td align="center" >'.$row['Main_Cat_Name'].'</td>
						<td align="center" ><img class="img img-thumbnail" width="80" height="80" src="'.$row['Sub_Cat_Path'].'"/></td>
						</tr>
					';
				}
			}
			else
			{
				echo '<tr><td colspan="6" align="center"><h1 class="text text-info">No data found..</h1></td></tr>';
			}
		}
		else
		{
			echo '<h1 class="text text-danger">Somethign went wrong...</h1>';
		}
		echo $output;
	}
}


?>