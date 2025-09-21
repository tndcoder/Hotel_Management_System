<!Doctype html>
<html>
<head>

         <meta charset="UTF-8">    
        <meta name="author" content="">    
        <meta name="description" content="">    
        <meta name="keywords" content="">   
  <title> Responsive contact us page </title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" type="text/css" href="contact.css">
  
</head>

<body>
	<section class="contact">
	  <div class="content">
	  <h1> Contact Us </h1>
	  <p> We hope you've enjoyed your stay from start to finish.<?p>
	  </div>
	  <div class="container">
	   <div class="contactInfo">  
	    <div class="box">
	     <div class="icon"><i class="fa fa-map-marker" area-hidden="true"></i></div>
		  <div class="text">
		      <h3> Address </h3>
		      <p> 1 galle Face,Colombo 5, Sri Lanka </p>
		   </div>
	      </div>
	 	  <div class="box">
	       <div class="icon"><i class="fa fa-phone" area-hidden="true"></i></div>
		    <div class="text">
		       <h3> Phone </h3>
		       <p> 507-265-3456 </p>
	        </div>
	       </div>
 		   <div class="box">
	        <div class="icon"><i class="fa fa-envelope" area-hidden="true"></i></div>
		     <div class="text">
		        <h3>Email </h3>
		        <p>wrub7d78i0e@temporary-mail.net</p>
	         </div>
		    </div>
	       </div>
	  
	       <div class="contactForm">
	        <form method="POST" action="contact_data.php">
		         <h2>Send Message </h2>
		         <div class="inputBox">
		       <input type="text" name="fname" required="required">
		        <span>Full Name </span> 
		     </div>

		      <div class="inputBox">
		   <input type="text" name="email" required="required">
		   <span>Email </span>
		   </div> 

		<div class="inputBox">
		   <textarea name="adtext" required="required"></textarea>
		   <span>Type your message </span> 
		</div>
		
		<div class="inputBox">
		   <input type="submit" name="" value="send">
		</div>

	   </form>


</section>
</body>
</html>