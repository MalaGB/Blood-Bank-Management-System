<!DOCTYPE html>
<html>  
	<head>  
		<title>
			Blood Bank Management System
		</title>  
        
		
		<link rel="icon" type="image/x-icon" href="favicon.ico" />
		<style>
			body{
				background-image:url("blood bank.jpg");
				background-repeat: no-repeat;
                background-attachment: fixed; 
                background-size: 100% 100% 100%;
				height:auto;
				border:40px solid red;
				background-size:cover;
				background-position :center;
			}
			</style>
	</head> 
	<style>
		*{
    padding: 0px;
}
html{
    background: linear-gradient(#333,#666,#333);  

}
img{
    filter: drop-shadow(5px 5px 5px #000);
}
form{ 
	
    font-style: italic;
    font-family: serif;
    color: red;
    width:250px;  
    border: 1px solid white;
    margin:auto;  
    background: rgba(0,0,0,0.5);  
    padding: 30px;  
    border-radius: 6px;
	background:transparent;

}  
#btn{  
    width:40%;
    font-size: 15px;
    color: white;  
    background: red;
    margin-left:60%; 
    padding: 7px 15px 7px 15px; 
    border: none;
    border-radius: 3px; 
}  
.input{
    width: 95%;
    border-radius: 4px;
    border: 1px solid #aaa;
    background: linear-gradient(white,#aaa);  
    margin-top: 4px;
    height: 20px;
}
#btn:hover{
    background: linear-gradient(red,black,red); 

}
.title{
    font-size:20;
    text-shadow:  2px 2px 4px #000000;
    font-weight: bold;
    color:red;
    margin: 80px;
    margin-bottom: 20px;
    font-style: italic;
}
.error{
    color: red;
    font-size: 15px;
}
		</style>
	<body>  
		<div class="title">	
			<center>
				<img src="res/images/logo.png" height = "100" width="100" align="top">
				<h1>BLOOD BANK MANAGEMENT SYSTEM</h1><br>
			</center>
		</div>
		<form name="f1" action = "login.php" method = "POST">  
			<h2>Login</h2>
			
			<?php
			session_start();
			if(isset($_SESSION["login_error"])){
				echo "<p class='error'>" .$_SESSION["login_error"]. "</p>";
				unset($_SESSION["login_error"]);
			}
			?>
			
			<p>  
				<label> UserName: </label><br><br>
				<input type = "text" class ="input" name  = "user" placeholder="Enter UserName" required />  
			</p>  
			<p>  
				<label> Password: </label>  
				<br><br>
				<input type = "password" class="input" name  = "pass" placeholder="Enter password" required />  
			</p>  
			<p>     
				<input type ="submit" id = "btn" value = "Login" name="submit"/>  
			</p>  
		</form>   
	</body>     
</html>  
