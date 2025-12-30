<?php
session_start();
include("connection.php");
if (!isset($_SESSION['email']) AND !isset($_SESSION['name']) )
{
    header('location:index.php');   
}
$producer_email = $_SESSION['email'];/* This is used to create the Directory with producer email name. */
$producer_name = $_SESSION['name'];
$query = " SELECT * FROM `producer` WHERE `agent_name` = '$producer_name' AND `agent_email` = '$producer_email'";
$s = $conn->prepare($query);
$s->execute();
$r = $s->fetch();
$agent_id = $r['agent_id'];
$agent_shop_name = $r['agent_shop_name'];
$agent_shop_address = $r['agent_address'];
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
        <div id="mainContent" align="center">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col col-md-6"><br>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h1>Uploading Your Products</h1>
                            </div>
                            <div class="panel-body">
                                <form action="<?php echo"".$_SERVER['PHP_SELF'];?>" method="post" id="myForm" enctype="multipart/form-data">
                                    <label class="text text-info">Select Main Category</label>
                                    <select class="form-control" id="main_cat_id" name ="main_cat_id" style="height: 35px;">
                                        <option class="form-control" value="0">Please select Main Category</option>
                                        <?php
                                        include("connection.php");
                                        $query = "SELECT * FROM `main_categories` ORDER BY main_cat_Name ASC ";
                                        $statement = $conn->prepare($query);
                                        $statement->execute();
                                        $r = $statement->fetchAll();
                                        foreach($r as $row)
                                        {
                                            echo '<option class="form-control" value="'.$row["main_cat_id"].'">'.$row["main_cat_Name"].'</option>';
                                        }
                                        ?>
                                    </select>
                                    <!-- Dynamic Sub cat -->
                                    <label class="text text-info" align="left">Select Item Name</label><br>
                                    <select id="product_type" name="product_type" class="form-control" style="height: 35px;">
                                       
                                    </select>
                                    <label class="text text-info">Item Price</label>
                                    <input type="number" name="amount" id="amount" class="form-control" placeholder="Enter price of the Item..">
                                    <label class="text text-info">Item Minimum Quantity</label><br>
                                    <input type="number" name="item_min_quantity" class="form-control" placeholder="Enter Minimum Quantity..">
                                    <label class="text text-info">Stock</label>
                                    <select name="stock" id="stock" class="form-control" style="height: 35px;">
                                        <option name="1" value="1">Available</option>
                                        <option name="0" value="0">Not Available</option>
                                    </select>
                                    <label class="text text-info">Select Image 1</label><br>
                                    <input type="file" name="img1" class="form-control">
                                    <label class="text text-info">Select Image 2</label><br>
                                    <input type="file" name="img2" class="form-control">
                                    <label class="text text-info">Select Image 3</label><br>
                                    <input type="file" name="img3" class="form-control">
                                    <p class="text text-danger">All Image sizes must be less than 2 MB (Resolution 250 X 250)</p>
                                    <label class="text text-info">Add Description</label><br>
                                    <textarea name="Description" id="Description" class="form-control"></textarea><br>
                                    <label class="text text-info">Add Specification</label><br>
                                    <textarea name="Specification" id="Specification" class="form-control"></textarea><br>
                                    <input type="submit" name="submit" value="Upload" class="btn btn-success">&nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; <input type="reset" value="Cancel !" class="btn btn-danger"><br>
                                    
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
<?php
if(isset($_POST["submit"]))
{
    $product_type = $_POST["product_type"];
    $sql1 = "SELECT * FROM `sub_categories` WHERE Sub_Cat_Name = '$product_type'";
    $st = $conn->prepare($sql1);
    $st->execute();
    $res = $st->fetch();
    $Sub_Cat_Id = $res['id'];
    $stock =$_POST["stock"];
    $Description = mysql_real_escape_string($_POST["Description"]);
    $Specification = mysql_real_escape_string($_POST["Specification"]);
    $amount = $_POST["amount"];
    $item_min_quantity = $_POST["item_min_quantity"];
    $item_total_amount = $amount * $item_min_quantity;
    $image1 = $_FILES['img1']['name'];
    $image1_size = $_FILES['img1']['size'];
    $image2 = $_FILES['img2']['name'];
    $image1_size = $_FILES['img1']['size'];
    $image3 = $_FILES['img3']['name'];
    $image1_size = $_FILES['img1']['size'];
    $ext1 = end(explode(".", $image1));
    $allowed_ext1 = array("png","jpeg","jpg");
    $ext2 = end(explode(".", $image2));
    $allowed_ext2 = array("png","jpeg","jpg");
    $ext3 = end(explode(".", $image3));
    $allowed_ext3 = array("png","jpeg","jpg");
    if((in_array($ext1, $allowed_ext1)) AND (in_array($ext1, $allowed_ext1)) AND (in_array($ext1, $allowed_ext1)))
    {
        if(!file_exists("uploaded_items/".$producer_email))
        {
            mkdir("uploaded_items/".$producer_email,0777,true);
        }
        $new_img1 = '';
        $new_img2 = '';
        $new_img3 = '';
        $new_name1 = md5(rand()).".".$ext1;
        $new_name2 = md5(rand()).".".$ext2;
        $new_name3 = md5(rand()).".".$ext3;     
        $path1 = "uploaded_items/".$producer_email."/".$new_name1;
        $path2 = "uploaded_items/".$producer_email."/".$new_name2;
        $path3 = "uploaded_items/".$producer_email."/".$new_name3;
        list($width1,$height1) = getimagesize($_FILES['img1']['tmp_name']); 
        list($width2,$height2) = getimagesize($_FILES['img2']['tmp_name']); 
        list($width3,$height3) = getimagesize($_FILES['img3']['tmp_name']); 
        if($ext1 =='png')
        {
            $new_img1 = imagecreatefrompng($_FILES['img1']['tmp_name']);
        }
        if($ext2 =='png')
        {
            $new_img2 = imagecreatefrompng($_FILES['img2']['tmp_name']);
        }
        if($ext3 =='png')
        {
            $new_img3 = imagecreatefrompng($_FILES['img3']['tmp_name']);
        }
        if(($ext1 =='jpg')||($ext1 =='jpeg'))
        {
            $new_img1 = imagecreatefromjpeg($_FILES['img1']['tmp_name']);

        }
        if(($ext2 =='jpg')||($ext2 =='jpeg'))
        {
            $new_img2 = imagecreatefromjpeg($_FILES['img2']['tmp_name']);

        }
        if(($ext3 =='jpg')||($ext3 =='jpeg'))
        {
            $new_img3 = imagecreatefromjpeg($_FILES['img3']['tmp_name']);

        }
        $new_width1 = $new_width2 = $new_width3 = 400;
        $new_height1 = $new_height2 = $new_height3 = 400;
        $tmp_img1 = imagecreatetruecolor($new_width1, $new_height1);
        $tmp_img2 = imagecreatetruecolor($new_width2, $new_height2);
        $tmp_img3 = imagecreatetruecolor($new_width3, $new_height3);
        imagecopyresampled($tmp_img1, $new_img1, 0, 0, 0, 0, $new_width1, $new_height1, $width1, $height1);
        imagecopyresampled($tmp_img2, $new_img2, 0, 0, 0, 0, $new_width2, $new_height2, $width2, $height2);
        imagecopyresampled($tmp_img3, $new_img3, 0, 0, 0, 0, $new_width3, $new_height3, $width3, $height3);
        imagejpeg($tmp_img1,$path1,100);
        imagejpeg($tmp_img2,$path2,100);
        imagejpeg($tmp_img3,$path3,100);
        imagedestroy($new_img1);
        imagedestroy($new_img2);
        imagedestroy($new_img3);
        imagedestroy($tmp_img1);
        imagedestroy($tmp_img2);
        imagedestroy($tmp_img3);
        $q = "INSERT INTO `items`(`item_Name`, `sub_cat_id` , `item_price`, `item_min_quantity`,`item_total_amount`, `item_stock`, `item_img_one`, `item_img_two`, `item_img_three`,`Description`,`Specification`, `agent_id`, `agent_name`, `agent_email`, `agent_shop`, `agent_shop_address`) VALUES ('$product_type','$Sub_Cat_Id','$amount','$item_min_quantity','$item_total_amount','$stock','$path1','$path2','$path3','$Description','$Specification','$agent_id','$producer_name','$producer_email','$agent_shop_name','$agent_shop_address')";
        $state = $conn->prepare($q);
        if($state->execute())
        {
            echo'<script type="text/javascript">alert("Successfull");</script>';
        }
        else
        {
            echo'<script type="text/javascript">alert("Not Successfull");</script>';
        }
    }
    else
    {
        echo'<script type="text/javascript">alert("Invalid File Format");</script>';
    }
}
?>
            </div><!-- Container -->
        </div>              
    </div>
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
   <script type="text/javascript">
        $(document).ready(function(){
            var id=0;

            display_items(id);

            function display_items(id)
            {
                var action = "fetch";
                $.ajax({
                    url:"action.php",
                    method:"post",
                    data:{action:action,id:id},
                    success:function(data)
                    {
                        $("#product_type").html(data);
                    }
                });
            }
            $('#main_cat_id').change(function(){
                var id = $(this).val();
                //alert(id);
                display_items(id);
            });
        });
    </script>
</body>
</html>