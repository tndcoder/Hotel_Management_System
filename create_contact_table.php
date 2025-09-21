<?php
include ("conn.php");
mysqli_select_db($conn,"my_HOTEL");

$sql1 = "CREATE TABLE contact_admin(full_name varchar(10),
         email varchar(25),
		 text varchar(20))";

$result1 = mysqli_query($conn,$sql1);

if(!$result1)
{die ("INVALID QUERY :".mysqli_error());}

else{echo "table create";}

mysqli_close($conn);

?>