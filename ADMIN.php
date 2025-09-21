<html>
    <head>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width,initial-scale=1.0">
	  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
<title> Admin  Page </title>
        <link rel="stylesheet" type="text/css" href="Admin.css">
    </head>
<body>

<ul>
<li><a  href="#section1">HOME</a></li>
<li><a  href="#section2">Room Booking</a></li>
<li><a  href="#section3">Contact servers</a></li>
<li><a  href="#section4">Payment</a></li>
<li><a  href="#section5">Log out</a></li>

</ul>
<div class="content">
<section id="section1" >


<main>
  <h1>Admin Dashboard</h1>
            <div class="cards">
                <div class="card">
                    <h2>Card 1</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
                <div class="card">
                    <h2>Card 2</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
                <div class="card">
                    <h2>Card 3</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
                <div class="card">
                    <h2>Card 4</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
            </div>
</main>





</section>

<section id="section2" >
<h2>Room booking</h2>
<button class="btn btn-primary my-5"><a href="" class="text-light">ADD USER </a></button>

</section>

<section id="section3" >
<div class="t3">
<h2>Contact servers</h2>
  <h3>LIst of new requests </h3>
  <table border="1" class="table">
  <th>
  <tr> 
      <th>Full_name</th>
        <th>Email</th>
		 <th>Comment</th>
		  <th>Action</th>
</tr>
</th>
<tbody>
<?php 
include ("conn.php");
mysqli_select_db($conn,"HOTEL");

//view data

$sql3 = "select * from contact_admin";
$result3 = mysqli_query($conn,$sql3);




if(!$result3)
{die ("INVALID QUERY :".mysqli_error());}

else{
	
	echo " <table border='1'>
<tr>
<th>Full name</th>
<th> email</th>
<th> comment</th>

</tr>";

  if($result3->num_rows >0){
while($row = mysqli_fetch_assoc($result3))
 {
 echo "<tr>";
 echo "<td>" .$row['full_name'] . "</td>";
 echo "<td>" .$row['email'] . "</td>";
echo "<td>" .$row['text'] . "</td>";
echo "<td>
		  <button class='btn11'><a class='btn1' href='update.php'>Accept</a></button> <br><br>
		   <button class='btn22'><a class='btn1' href='delete.php'>CANCEL</a></button>
		  </td>";
echo "</tr>";

}
 echo "</table>";
	
  }	
	
	
	
	
	
	
	
	
	
}

mysqli_close($conn);
?>
</tbody>
</table>




</div>

</section>


<section id="section4" >
<h2> PAYMENT </h2>

<div class='container pt-5'>
<h2>Payment</h2
  <div class='row'>
   <div class='col-md-4'>
   <div class='form-group'>
  <lable>INVOICE NO</lable>
  <input type='text' name='invoice_no' required class='form-control'>
</div>
<div class='form-group'>
  <lable>INVOICE DATE</lable>
  <input type='text' name='invoice_date' required class='form-control'>
</div
   </div>
<div class='col-md-8'>

</div>

</div>
</section>


<section id="section5" >
<h2>Log out</h2>




</section>

</div>











</body>
</html>