<?php

// servername => localhost
// username => root
// password => specify your password here
// database name => staff
$conn = mysqli_connect("localhost", "root", "", "loginsign_db");

// Check connection
if ($conn === false) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

// Taking all values from the form data(input)
$first_name = mysqli_real_escape_string($conn, $_REQUEST['first_name']);
$last_name = mysqli_real_escape_string($conn, $_REQUEST['last_name']);
$middle_name = mysqli_real_escape_string($conn, $_REQUEST['middle_name']);
$pincode = mysqli_real_escape_string($conn, $_REQUEST['pincode']);
$address = mysqli_real_escape_string($conn, $_REQUEST['address']);
$phone_num= mysqli_real_escape_string($conn, $_REQUEST['phone_num']);
$email = mysqli_real_escape_string($conn, $_REQUEST['email']);
$querry = mysqli_real_escape_string($conn, $_REQUEST['querry']);

// Check if email already exists
$email_check_query = "SELECT * FROM query WHERE email='$email' LIMIT 1";
$email_result = mysqli_query($conn, $email_check_query);

if (mysqli_num_rows($email_result) > 0) {
    // Email already exists, handle accordingly (e.g., show an alert)
    echo "<script>alert('Email already exists');</script>";
} else {
    // Check if username already exists based on first, middle, and last names
    $username_check_query = "SELECT * FROM query WHERE first_name='$first_name' AND middle_name='$middle_name' AND last_name='$last_name' LIMIT 1";
    $username_result = mysqli_query($conn, $username_check_query);

    if (mysqli_num_rows($username_result) > 0) {
        // Username already exists, handle accordingly (e.g., show an alert)
        echo "<script>alert('Username already exists');</script>";
        exit(); 
    } else {
        // Perform insert query execution
        $insert_query = "INSERT INTO query (first_name, last_name, middle_name, pincode, address, email, phone_num, querry ) 
                        VALUES ('$first_name', '$last_name', '$middle_name', '$pincode', '$address', '$email', '$phone_num', '$querry')";

        if (mysqli_query($conn, $insert_query)) {
            echo "<h3>Data send to us successfully.</h3>";

            echo nl2br("\nFirst Name: $first_name\nMiddle Name: $middle_name\nLast Name: $last_name\nGender: $address\nAddress: $address\nEmail: $email");

        } else {
            echo "ERROR: Failed to execute $insert_query. " . mysqli_error($conn);
        }
    }
}

// Close connection
mysqli_close($conn);
?>
<html>
<head><link rel="icon" type="image/x-icon" href="./favicon.ico">
<style>*{background-color: bdf3ca;}
#r{
    background-color: blue;
    padding:10px;
    font-size:18px;
    font-family:'Times New Roman';
    border:2px solid white;
    color:white;
}
</style></head>
<body>
&nbsp;
<a href="index.php" onclick="clides()"><button id="r">Go Back To Home Page</button></a><script>function clides(){alert("Wait We are Loading the Home Page")}</script></body></html>