<?php
include ("conn.php");
mysqli_select_db($conn,"my_HOTEL");

$sql1 = "CREATE TABLE admin_detail(name varchar(20) ,
                           email varchar(20),
                            address varchar(30),
							city varchar(15),
							phone int(10),
							DOB date,
							gender varchar(8),
							User_name varchar(10),
							pasword varchar(8))";

$result1 = mysqli_query($conn,$sql1);

if(!$result1)
{die ("INVALID QUERY :".mysqli_error());}

else{echo "table create";}

mysqli_close($conn);

?>