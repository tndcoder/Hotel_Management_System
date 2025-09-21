<?php
include ("conn.php");
$result = mysqli_query($conn,"CREATE DATABASE my_HOTEL");

if(!$result)
{die ("INVALID QUERY :".mysqli_error());}

else{echo "database create";}

mysqli_close($conn);

?>