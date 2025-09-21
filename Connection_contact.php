<?php

 $servername="localhost";
$username="root";
$password="";
$database="contact";
$conn=new mysqli($servername,$username,$password,$database);

if($conn-> connect_error){
   die("Connection error");

}else{
  echo "your messege send to admin";

}














?>