<?php

$nums = array(1,2,3);
echo '<a href="home2.php?item='.$nums.'" id="id" name="id">Go</a>';
if(isset($_GET['$nums']))
{
	$new_nums = $_GET['items'];
	foreach ($new_nums as $key => $value) {
		echo $value;
	}
}
?>
