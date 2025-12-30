<?php
//Server Name
$server = "localhost";
//Username
$username = "root";

$password = "";

$database = "faya";

$dsn = "mysql:host=".$server.";dbname=".$database.";";

$conn = new PDO($dsn,$username,$password);

if(!$conn)
{
	echo "Not Connected!!!";
}

?>