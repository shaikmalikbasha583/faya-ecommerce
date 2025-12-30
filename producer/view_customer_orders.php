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
        <div class="container">
            <br>
            <div class="row">
                <div class="col col-sm-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h1 class="text-center">Your Orders</h1>
                        </div>
                        <div class="panel-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th align="center">S.No</th>
                                        <th align="center">Name</th>
                                        <th align="center">Email ID</th>
                                        <th align="center">Mobile</th>
                                        <th align="center">Address</th>
                                        <th align="center">Product Name</th>
                                        <th align="center">Product Icon</th>
                                        <th align="center">Pdt Min.Qty</th>
                                        <th align="center">Pdt Amount</th>
                                        <th align="center">Ordered On</th>
                                        <th align="center">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        include("connection.php");
                                        $statement = $conn->prepare("SELECT * FROM `orders` WHERE `agent_id` = '$agent_id' AND order_status = 1");
                                        $statement->execute();
                                        if($statement->rowCount() > 0)
                                        {
                                            $count =0;
                                            $res = $statement->fetchAll();
                                            foreach($res as $r)
                                            {
                                                $count=+1;
                                                $date = new DateTime($r['order_date']);
                                                echo'
                                                    <tr>
                                                        <td align="center">'.$count.'</td>
                                                        <td align="center">'.$r["end_user_name"].'</td>
                                                        <td align="center">'.$r["end_user_email"].' ID</td>
                                                        <td align="center">'.$r["end_user_mobile"].'</td>
                                                        <td align="center">'.$r["end_user_address"].'</td>
                                                        <td align="center">'.$r["product_name"].'</td>
                                                        <td align="center"><img class="img img-thumbnail" width="50" height="50" src="'.$r["product_icon"].'"/></td>
                                                        <td align="center">'.$r["product_min_quantity"].'</td>
                                                        <td align="center">'.$r["product_price"].'</td>
                                                        <td align="center">'.$date->format("d/m/Y").'</td>
                                                        <td align="center">'.$r["product_price"] * $r["product_min_quantity"].' Rs.</td>
                                                    </tr>                                                   
                                                ';
                                            }

                                        }
                                        else
                                        {
                                            echo'
                                                <tr><td colspan="11" align="center">No Orders Still Yet...</td></tr>
                                            ';
                                        }
                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>             
    </div>
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            
        });
    </script>
</body>
</html>