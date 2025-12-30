<!DOCTYPE html>
<html>
<head>

	<title>Admin | FAYA - India's Largest Trading Business</title>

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
				<a class="navbar-brand" href="home.php">FAYA - India's Largest Trading Business</a>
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
		<div id="mainContent" align="center"><br />
			<div class="container">
				<div class="row justify-content-center">
					<div class="col col-md-6">
						<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" enctype="multipart/form-data">
							<table class="table table-bordered table-hover" cellpadding="5" align="center">
								<thead>
									<tr class="bg-info">
										<td colspan="2" align="center"><h1>Adding Sub Categories</h1></td>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td align="right" width="50%"><b>Select Main Category :</b></td>
										<td><select class="form-control" name="main_cat_id" id="main_cat_id" style="height: 35px;">
											<?php
											include("connection.php");
											$sql = "SELECT * FROM `main_categories` ";
											$s = $conn->prepare($sql);
											$s->execute();
											$result = $s->fetchAll();
											foreach($result as $row)
											{
											?>
											<option class="form-control" name="<?php echo $row['main_cat_id']; ?>" value="<?php echo $row['main_cat_id']; ?>"><?php echo $row['main_cat_Name']; ?></option>
											<?php
											}
											 ?>
										</select></td>
									</tr>
									<tr>
										<td align="right" width="50%"><b>Name :</b></td>
										<td><input type="text" name="sub_cat_name" id="sub_cat_name" class="form-control" placeholder="Enter Sub category name.." required></td>
									</tr>
									<tr>
										<td align="right" width="50%"><b>Select Avatar :</b></td>
										<td><input type="file" name="file" id="file" class="form-control" required></td>
									</tr>
									<tr>
										<td align="right"><b>Minimum Price :</b></td>
										<td><input type="text" name="min_price" class="form-control" required></td>
									</tr>
									<tr>
										<td align="right"><b>Maximum Price :</b></td>
										<td><input type="text" name="max_price" class="form-control" required></td>
									</tr>
									<tr>
										<td colspan="2" align="center"><p class="text text-danger">File must be less than 1 MB.( Resolution 150 x 150 )</p></td>
									</tr>
									<tr>
										<td align="center"><input type="submit" name="submit" id="submit" value="Add !" class="btn btn-success"></td>
										<td align="center"><input type="reset" name="submit" id="submit" value="Cancel !" class="btn btn-danger"></td>
									</tr>
								</tbody>
							</table>
						</form>
					</div>
				</div>						
			</div>
		</div>				
	</div>
	<?php
	include("connection.php");
	if(isset($_POST["submit"]))
	{
		$main_cat_id = $_POST["main_cat_id"];
		$sub_cat_name = $_POST["sub_cat_name"];
		$name = $_FILES['file']['name'];
		$size = $_FILES['file']['size'];
		$min_price = $_POST["min_price"];
		$max_price = $_POST["max_price"];
		$ext = end(explode(".", $name));
		$allowed_ext = array("png","jpeg","jpg");
		$query = " SELECT * FROM `main_categories` WHERE `main_cat_id` = '$main_cat_id' ";
		$s = $conn->prepare($query);
		$s->execute();
		$result = $s->fetch();
		$main_cat_name = mysql_real_escape_string($result['main_cat_Name']);
		if(in_array($ext, $allowed_ext))
		{
			if($size < (1024 * 1024))
			{
				$new_img = '';
				$new_name = md5(rand()).".".$ext;
				if(!file_exists("sub_cat_avatar"))
				{
					mkdir("sub_cat_avatar",0777,true);
				}
				$path = 'sub_cat_avatar/'.$new_name;
				list($width,$height) = getimagesize($_FILES['file']['tmp_name']); 
				if($ext =='png')
				{
					$new_img = imagecreatefrompng($_FILES['file']['tmp_name']);
				}
				if(($ext =='jpg')||($ext =='jpeg'))
				{
					$new_img = imagecreatefromjpeg($_FILES['file']['tmp_name']);

				}
				$new_width = 100;
				$new_height = 100;
				$tmp_img = imagecreatetruecolor($new_width, $new_height);
				imagecopyresampled($tmp_img, $new_img, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
				imagejpeg($tmp_img,$path,100);
				imagedestroy($new_img);
				imagedestroy($tmp_img);
				$sql = " INSERT INTO `sub_categories`(`Sub_Cat_Name`, `Main_Cat_Name`, `Sub_Cat_Path`,`main_cat_id`,`min_price`,`max_price`) VALUES ('$sub_cat_name','$main_cat_name','$path','$main_cat_id','$min_price','$max_price') ";
				$statement = $conn->prepare($sql);
				if($statement->execute())
				{
					echo '<script type="text/javascript">alert("Successfully Added..");</script>';
				}
				else
				{
					echo '<script type="text/javascript">alert("Something went wrong..");</script>';
				}

			}
			else
			{
				echo '<script type="text/javascript">alert("File size must less than 1 MB");</script>';
			}

		}
		else
		{
			echo '<script type="text/javascript">alert("Invalid file type.Please select Images only");</script>';
		}
	}
	?>
	<script type="text/javascript" src="js/jquery.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
</body>
</html>





