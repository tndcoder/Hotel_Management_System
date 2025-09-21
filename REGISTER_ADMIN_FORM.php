<!DOCTYPE html>
<html>
  <head>
    <title>ADMIN's Registration Form</title>
	 <meta charset="UTF-8">    
        <meta name="author" content="">    
        <meta name="description" content="">    
        <meta name="keywords" content="">   
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
   <link rel="stylesheet" type="text/css" href="register_admin_form.css">
  </head>
  <body>
    <div class="testbox">
      <form action="admin_login_data.php">
        <div class="banner">
          <h1>Admin's Registration Form</h1>
        </div>
        <p>New Admin's Information</p>
        <div class="item">
          <label for="name">Name<span>*</span></label>
          <input id="name" type="text" name="name" required/>
        </div>
        <div class="item">
          <label for="email">Email Address<span>*</span></label>
          <input id="email" type="email" name="email" required/>
        </div>
        <div class="item">
          <label for="address">Address<span>*</span></label>
          <input id="address" type="address" name="address" required/>
        </div>
        <div class="item">
          <label for="city">City<span>*</span></label>
          <input id="city" type="text" name="city" required/>
        </div>
        
        
        <div class="item">
          <label for="phone">Phone<span>*</span></label>
          <input id="phone" type="number" name="phone" required/>
        </div>
        <div class="item">
          <label for="bdate">Date of Birth<span>*</span></label>
          <input id="bdate" type="date" name="bdate" required/>
          <i class="fas fa-calendar-alt"></i>
        </div>
        <div class="question">
          <label>Gender</label>
          <div class="question-answer">
            <div>
              <input type="radio" value="none" id="radio_1" name="gender"/>
              <label for="radio_1" class="radio"><span>Male</span></label>
            </div>
            <div>
              <input  type="radio" value="none" id="radio_2" name="gender"/>
              <label for="radio_2" class="radio"><span>Female</span></label>
            </div>
          </div>
        </div>
        <div class="item">
          <p>education</p>
          <select>
            <option selected value="" disabled selected></option>
            <option value="course-type" >GCE A/L</option>
            <option value="short-courses">GCE o/l</option>
            <option value="featured-courses">graduated</option>
            <option value="undergraduate">diploma</option>
          </select>
        </div>
		
		<div class="item">
          <label for="ad">Admin id<span>*</span></label>
          <input id="aid" type="text" name="aid" maxlength="3" required/>
        </div>
		
		
		 <div class="item">
          <label for="us">User Name<span>*</span></label>
          <input id="username" type="text" name="username" maxlength="10" required/>
        </div>
		
		
		<div class="item">
          <label for="pwd">password<span>*</span></label>
          <input id="pw" type="text" name="pw" maxlength="8" required/>
        </div>
		
		
		
        
        <div class="btn-block">
          <input type="submit" name="" value="submit">
        </div>
      </form>
    </div>
  </body>
</html>