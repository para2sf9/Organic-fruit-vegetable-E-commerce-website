<?php
     $connect= mysqli_connect('localhost','root','','loginsign_db');
if(isset($_POST['submit'])){
    $newpass= $_POST['newpass'];
    $pass = password_hash($newpass, PASSWORD_DEFAULT);
    $email =$_GET['email'];
    $changepass=mysqli_query($connect,"UPDATE users SET password='".$pass."' WHERE email='".$email."'");
    if($changepass){
        echo'<div style="text-align:center;color:green;font-size:30px;top:5%;">your password is changed.</div>';
        header('Refresh:2;url=login.php');
    }else{
        echo '<script>alert("error in changing the password");</script>';
    }
}
?>
<html>
    <head>
        <title>Reset Password</title>
        <link rel="icon" type="image/x-icon" href="./favicon.ico">
        <style>
            body{
                background-color: #bdf3ca;
            }
            form{
                justify-content: center;
                padding:10px;
                margin-left:38%;
                margin-right:39%;
                margin-top:15%;
                border:2px solid green;
                border-radius: 10px;
            }
            input{
                font-size:20px;
                padding:10px;
                border-radius: 10px;
            }
            button{
                padding:5px 10px;
                background-color: crimson;
                color:white;
                border:1px solid white;
                border-radius: 10px;
            }
        </style>
    </head>
    <body>
        <form method="post">
            <table>
                <tr>
                    <td><input type="text" name="newpass" placeholder="Enter your new password"></td>
                </tr>
                <tr>
                    <td><button name="submit">Change</button></td>
                </tr>
            </table>
        </form>
    </body>
</html>