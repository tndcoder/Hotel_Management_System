<?php
include ("conn.php");
mysqli_select_db($conn,"my_HOTEL");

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

}
 echo "</table>";
	
  }	
	
	
	
	
	
	
	
	
	
}

mysqli_close($conn);

?>