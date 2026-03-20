<?php
    $connect= mysqli_connect('localhost','root','','loginsign_db');
    if(isset($_POST['submit'])){
        $email =$_POST['email'];
        $check_email = mysqli_query($connect,"SELECT * FROM users WHERE email ='".$email."'");
        if(mysqli_num_rows($check_email)==1){
            header('location:resetpass.php?email='.$email);
        }else{
            echo "<div style='text-align:center;font-size:30px;top:5%;color:green;'>Email does not exist!</div>";
        }
    }
?>
<html>
    <head>
        <title>resetpassword</title>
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
                    <td>
                        <input type="text" name="email" placeholder="Enter Your email">
                    </td>
                </tr>
                <tr>
                    <td><button name="submit">Check</button></td>
                </tr>
            </table>
        </form>
    </body>
</html>