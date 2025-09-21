<?php
include("Connection_contact.php");


$F_name=$_POST['fname'];
$email=$_POST['email'];
$comment=$_POST['adtext'];


$sql="insert into custormer(Full_name,Email,comment) values(?,?,?)";
$result=$conn->prepare($sql);


$result->bind_param("sss",$F_name,$email,$comment);



if($result->execute()){

echo "";


}else
{echo "INSERT DATA ERORROR";}















?>