<?php

$servername = "localhost";
$username = "mysqluser";
$password = "mysqluserpwd";

$conn = mysqli_connect($servername,$username,$password);

if(!$conn){
	
   die ("connection failed : ".mysqli_connect_error());	
	
}
echo "connection successfully.";