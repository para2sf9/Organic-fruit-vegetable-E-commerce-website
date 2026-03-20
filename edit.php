<?php 
session_start();

if (isset($_SESSION['id']) && isset($_SESSION['email'])) 
$host='localhost';
$username='root';
$password='';
$db='loginsign_db';
$conn=mysqli_connect($host,$username,$password,$db);
$sql = "SELECT * FROM users WHERE id = ?";
include 'php/User.php';
$user = getUserById($_SESSION['id'], $conn);

 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
  <link rel="icon" type="image/x-icon" href="./favicon.ico">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit Profile</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<style>
		.w-450 {
			width: 450px;
			border:1px solid #fff;
			border-radius:10px;
			background-color: #000000a6;
		}
		.vh-100 {
			min-height: 100vh;
		}
		.w-350 {
		width: 350px;
		}
		body{
			background-image:url("2.png");
			background-size:100%;
		}
		h4{
			text-align: center;
			color: white;
			font-family: Georgia, 'Times New Roman', Times, serif;
		}
		.form-label{
			color: white;
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
		}
	</style>
</head>
<body>
    <?php if ($user) { ?>

    <div class="d-flex justify-content-center align-items-center vh-100">
        
        <form class="shadow w-450 p-3" 
              action="php/edit.php" 
              method="post"
              enctype="multipart/form-data">

            <h4 class="display-4  fs-1">Edit Profile</h4><br>
            <?php if(isset($_GET['error'])){ ?>
            <div class="alert alert-danger" role="alert">
              <?php echo $_GET['error']; ?>
            </div>
            <?php } ?>

            <?php if(isset($_GET['success'])){ ?>
            <div class="alert alert-success" role="alert">
              <?php echo $_GET['success']; ?>
            </div>
            <?php } ?>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="text" 
                   class="form-control"
                   name="email"
                   value="<?php echo $user['email']?>">
          </div>

          <div class="mb-3">
            <label class="form-label">User name</label>
            <input type="text" 
                   class="form-control"
                   name="uname"
                   value="<?php echo $user['username']?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Profile Picture</label>
            <input type="file" 
                   class="form-control"
                   name="pp">
            <img src="upload/<?=$user['pp']?>"
                 class="rounded-circle"
                 style="width: 70px;height:70px; border-radius:50%;margin-top:10px;">
            <input type="text"
                   hidden="hidden" 
                   name="old_pp"
                   value="<?=$user['pp']?>" >
          </div>
          
          <button type="submit" class="btn btn-primary">Update</button>
          <a href="index.php" class="link-secondary">Home</a>
        </form>
    </div>
    <?php }else{ 
        header("Location: sign.php");
        exit;

    } ?>
</body>
</html>