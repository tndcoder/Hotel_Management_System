<?php
include ("conn.php");
mysqli_select_db($conn,"my_HOTEL");


$adminid= $_POST ['aid'];
$name = $_POST['username'];
$password= $_POST['pw'];





$sql2 = "INSERT INTO admin(adminID,admin_name,password) VALUES ('$adminid','$name','$password')";

$result2 = mysqli_query($conn,$sql2);


if(!$result2)
{die ("INVALID QUERY :".mysqli_error());}

else{echo "registerd successfully!";}

header("location:REGISTER_ADMIN_FORM.php");


mysqli_close($conn);
?>