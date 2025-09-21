<?php
  include("Connection_AL.php");



?>
<!DOTYPE HTML>
<html>
    <head>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width,initial-scale=1.0">
<title> Admin Login Page </title>
        <link rel="stylesheet" type="text/css" href="admin_login.css">
    </head>
<body>

    <div id="formd">
      <img src="images.png" class="avatar">
      <h1>Loging Form</h1>

      <form name="form" action="loginpage.php" method="POST">
Username : <input type="text" id="user" name="user"placeholder="Enter User Name" >
       <br><br>
Password : <input type="password" id="pw" name="pw" placeholder="Enter Password">
       <br><br>
       <input type="submit" id="btn" value="LOGIN" name="submit">
     <br><br>

        <a href="#">Lost Your Password?</a><br>
        <a href="#">Dont Have an Account?</a>

       </form>
     
    </div>
</body>
</html>