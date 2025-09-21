<?php
     include("Connection_AL.php");
   if(isset($_POST['submit']))
{
     $username=$_POST['user'];
     $password=$_POST['pw'];
$sql="select * from login_data where username='$username' and password='$password'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result,MYSQLI_ASSOC);
$count=mysqli_num_rows($result);

if($count==1)
{header("location:ADMIN.php");}

else

{echo '<script>
   window.location.href="admin_loging.php";
alert("LOGING FAILED.INVALID USER NAME OR PASSWORD")
</script>';}


}


?>