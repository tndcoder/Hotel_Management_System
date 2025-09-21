<?php
include ("conn.php");
mysqli_select_db($conn,"my_HOTEL");

$name = $_POST['fname'];
$email= $_POST['email'];
$comment = $_POST['adtext'];



$sql2 = "INSERT INTO contact_admin(full_name,email,text) VALUES ('$name','$email','$comment')";

$result2 = mysqli_query($conn,$sql2);


if(!$result2)
{die ("INVALID QUERY :".mysqli_error());}

else{echo "";}
header("location:contact.php");

mysqli_close($conn);
























?>