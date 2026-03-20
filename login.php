<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>PCOV Login</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
	<link rel="icon" type="image/x-icon" href="./favicon.ico">
	<link rel="stylesheet" href="login.css">
</head>
<body>
<div class="wrapper">
	<div class="inner-warpper text-center">
    	<form action="php/login.php" method="post">
			<h2 class="display-4  fs-1" style="color:white;font-family:Georgia, 'Times New Roman', Times, serif;font-size:30px;">Login</h2><br>
    		<?php if(isset($_GET['error'])){ ?>
    		<div class="alert alert-danger" style="color:green;background-color:white;border-radius:5px;padding:5px;margin:10px;" role="alert">
			  <?php echo $_GET['error']; ?>
			</div>
		    <?php } ?>

		  <div class="input-group">
          <label class="palceholder" for="username">UserName</label>
          <input class="form-control" name="uname" id="username" type="text" value="<?php echo (isset($_GET['uname']))?$_GET['uname']:"" ?>" placeholder="" onfocus="this.placeholder=''"/>
          <span class="lighting"></span>
        	</div>

		  <div class="input-group">
          <label class="palceholder" for="password">Password</label>
          <input class="form-control" name="pass" id="password" type="password" placeholder="" onfocus="this.placeholder=''"/>
          <span class="lighting"></span>
        	</div>
		  
		  <button type="submit" id="login" name="login" default>Login</button>
        <div class="clearfix supporter">
          <div class="pull-left remember-me"><br>
            <input id="rememberMe" type="checkbox" name="remember_me">
            <label for="rememberMe">Remember Me</label>
        </div>
		<br><a class="forgot pull-right" href="verification.php">Forgot Password?</a>
        </div>
		</form>
	</div>
		<div class="signup-wrapper text-center">
      		<a href="sign.php">Don't have an accout? <span class="text-primary">Create account</span></a>
    	</div>
</div>
<script src='https://code.jquery.com/jquery-2.2.4.min.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.15.0/jquery.validate.min.js'></script><script  src="./script.js"></script>
</body>
</html>