<?php
include ("conn.php");
mysqli_select_db($conn,"my_HOTEL");




$name=$_POST['name'];	$email=$_POST['email'];	$address=$_POST['address'];	$city=$_POST['city'];	$phone=$_POST['phone'];	$DOB=$_POST['bdate'];	$gender=$_POST['gender'];	$User_name=$_POST['username'];	$pasword=$_POST['pw'];



$sql2 = "INSERT INTO admin_detail(name,email,address,city,phone,DOB,gender,User_name,pasword) VALUES ('$name','$email','address','$city','$phone','$DOB','$gender','$User_name','$pasword')";

$result2 = mysqli_query($conn,$sql2);


if(!$result2)
{die ("INVALID QUERY :".mysqli_error());}

else{echo "registerd successfully!";}

header("location:REGISTER_ADMIN_FORM.php");


mysqli_close($conn);
?>