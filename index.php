<?php session_start();
if (isset($_SESSION['id']))  
  require "db_conn.php";
  include 'php/User.php';
  $user = getUserById($_SESSION['id'], $conn); 
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="description" content="PCOV Organis Products">
        <meta name="keywords" content="Fruits, Vegetables, Best Quality,High Quantity,Attractive Discounts,Organic">
        <meta name="author" content="Paras,Chetan,Omkar&Varun">
        <meta name="viewport" content="width=device-width, intial-scale=1.0">
        <meta http-equiv="refresh" content="1200" />
        <meta http-equiv="X-UA-Compatiable" content="IE=edge">
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="toep.css">
	      <link rel="stylesheet" href="container.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <title>Organic Fruits & Vegetables</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link rel="icon" type="image/x-icon" href="./favicon.ico">
        <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    </head>
    <body onload="document.getElementById('myModal').style.display='block'">
      <div id="myModal" class="modal">
        <div class="modal-content">
          <span class="close">&times;</span>
          <p id="net" style="font-weight:bold;text-align:center"></p>
        </div>
      </div>
      <div id="myModal4" class="modal4">
        <div class="modal-content4">
          <span class="close4">&times;</span>
          <p id="net4" style="font-weight:bold;text-align:center"><a href="#" style="list-style:none;text-decoration:none;margin-left:12px;">Organic Farming</a><hr><a href="#" style="list-style:none;text-decoration:none;margin-left:50px;">Agricultural Kits</a><hr><a href="#" style="list-style:none;text-decoration:none;text-align:center;margin-left:50px;">Organic Fertilizer</a></p>
        </div>
        </div>
            <marquee scrollamount="20" behavior="slide" style="text-align: center; font-size:14px;" class="mar1"><p class="blink"><u>Get up to 50% off on First Product&nbsp; |&nbsp; Free Shipping for all orders above Rs.10000&nbsp; | &nbsp;For more updates please check out our mails&nbsp; | &nbsp;Get our Products throughout the Globe. </u></p></marquee> 
            <header>
            <?php
          $sName = "localhost";
          $uName = "root";
          $pass = "";
          $db_name = "loginsign_db";
          $conn= mysqli_connect($sName,$uName,$pass,$db_name);
          $sel="SELECT * FROM users";
          $query=mysqli_query($conn,$sel);
          $result=mysqli_fetch_assoc($query);
          ?>
            <nav class="nav-bar">
		        <ul>
                    <li><a href="#" class="active">Home</a></li>
                    <li><a href="#shoppy">Shop</a></li>
                    <li><a href="https://www.fao.org/home/en">Agriculture</a></li>
                    <li><a href="#" onclick="document.getElementById('myModal4').style.display='block'">Services</a></li>
                    <li><a href="agreement.php">Agreements</a></li>
                    <li><a href="#gerl">About Us</a></li>
                    <li><a href="#contactus">Contact Us</a></li>
                    <span style="font-family:Georgia, 'Times New Roman', Times, serif;font-size:20px;margin-top:3px;margin-left:10px;color:green; float:right;"><?=$user['username']?></span>
                    <div class="search">
                        <input type="search" name="s1" onkeypress="search()" id="find" placeholder='Type to Search PCOV Organics'  onfocus="this.placeholder=''" 
                        onblur="this.placeholder='Type to Search PCOV Organics'">
                        <a><i id="find" onclick="search()" class="fa fa-search icon-search"></i></a>
                    </div>
            </ul>
            </nav> 
    <div class="user">
      <i class="material-icons osd" onclick="document.getElementById('myModal3').style.display='block'">&#xe547;</i><sup id="news" onclick="document.getElementById('myModal3').style.display='block'">0</sup>
      <img src="upload/<?=$user['pp']?>"
    		     style="width:40px;height:35px;border-radius:50%;margin-top:0px;" onclick="document.getElementById('myModal2').style.display='block'">
    </div> 
    <div id="myModal3" class="modal3">
      <div class="modal-content3">
        <span class="close3">&times;</span>
        <p id="net3" style="list-style:none;text-decoration:none;margin-left:80px;">Hello HTML</p>
      </div>
    </div>
    <div id="myModal2" class="modal2">
      <div class="modal-content2">
        <p id="net2" style="font-weight:bold;"><span class="close2">&times;</span><span>
        <?php if ($user) { ?>
    <div class="d-flex justify-content-center align-items-center vh-100">
    	
    	<div class="shadow w-350 p-3 text-center">
    		<img src="upload/<?=$user['pp']?>"
    		     style="width:70px;height:55px;border-radius:50%;margin-left:10px;margin-right:10px;">
             <a>Profile</a>
             <h6 style="margin-left:10px;"><?=$user['username']?></h6>
             <h6 style="margin-left:10px;margin-top:0px;"><?=$user['email']?></h6>
		</div>
    </div>
    <?php }else { 
     header("Location: login.php");
     exit;}?>
     </span><hr><a href="#fruits" style="list-style:none;text-decoration:none;margin-left:80px;">Product</a><hr><a href="#gerl" style="list-style:none;text-decoration:none;margin-left:80px;">About Us</a><hr><a href="#contactus" style="list-style:none;text-decoration:none;margin-left:75px;">Contact Us</a><hr><a href="logout.php"><button type="submit" style="background:transparent;border:0;margin-left:70px;"><i class="fa fa-sign-out" style="font-size:24px"></i>&nbsp;&nbsp;Logout</button></a></p>
      </div>
    </div>
  </header>
  <section class="container2">
    <div class="slider-wrapper">
       <div class="slider">
        <img id="slide-14" src="./1.png" alt="1">
        <img id="slide-74" src="./7.png" alt="7">
        <img id="slide-54" src="./5.png" alt="5">
        <img id="slide-24" src="./2.png" alt="2">
         <img id="slide-34" src="./3.png" alt="3">
         <img id="slide-44" src="./4.png" alt="4">
         <img id="slide-64" src="./6.png" alt="6">
     </div>
     <div class="slider-nav">
        <a href="#slide-14"></a>
        <a href="#slide-74"></a>
        <a href="#slide-54"></a>
        <a href="#slide-24"></a>
        <a href="#slide-34"></a>
        <a href="#slide-44"></a>
        <a href="#slide-64"></a>
     </div>
    </div>
</section>
<script type="text/javascript">
  function first(){
    document.getElementById("slide-14").src="1.png";
  }
  function second(){
    document.getElementById("slide-14").src="7.png";
  }
  function third(){
    document.getElementById("slide-14").src="5.png";
  }
  function four(){
    document.getElementById("slide-14").src="2.png";
  }
  function five(){
    document.getElementById("slide-14").src="3.png";
  }
  function six(){
    document.getElementById("slide-14").src="4.png";
  }
  function seven(){
    document.getElementById("slide-14").src="6.png";
  }
  setInterval(first,5000);
  setInterval(second,10000);
  setInterval(third,15000);
  setInterval(four,20000);
  setInterval(five,25000);
  setInterval(six,30000);
  setInterval(seven,35000);
</script>
<section id="shoppy">
  <img src="s2.jpg" width="100%" height="83.5px">
</section>
<section>
  <div class="scrollable-tabs-container">
    <div class="left-arrow">
      <svg
        xmlns="http://www.w3.org/2000/svg"
        fill="none"
        viewBox="0 0 24 24"
        stroke-width="4.5"
        stroke="currentColor"
        class="w-6 h-6"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M15.75 19.5L8.25 12l7.5-7.5"
        />
      </svg>
    </div>

    <ul>
      <li><a href="#fruits" class="active">All</a></li>
      <li><a href="Subscribe.html">Mango</a></li>
      <li><a href="Subscribe.html">Apples</a></li>
      <li><a href="Subscribe.html">Tomatos</a></li>
      <li><a href="Subscribe.html">Onions</a></li>
      <li><a href="Subscribe.html">Kiwis</a></li>
      <li><a href="Subscribe.html">Pears</a></li>
      <li><a href="Subscribe.html">Cherries</a></li>
      <li><a href="Subscribe.html">Potatos</a></li>
      <li><a href="Subscribe.html">Grappes</a></li>
      <li><a href="Subscribe.html">Cantaloupes</a></li>
      <li><a href="Subscribe.html">Oranges</a></li>
      <li><a href="Subscribe.html">Cacaos</a></li>
      <li><a href="Subscribe.html">Leaf Vegetables</a></li>
      <li><a href="Subscribe.html">More</a></li>
    </ul>

    <div class="right-arrow active">
      <svg
        xmlns="http://www.w3.org/2000/svg"
        fill="none"
        viewBox="0 0 24 24"
        stroke-width="4.5"
        stroke="currentColor"
        class="w-6 h-6"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M8.25 4.5l7.5 7.5-7.5 7.5"
        />
      </svg>
    </div>
  </div>
  <script src="main1.js"></script>
</section> 
<section class="category-fruitsveggies">
  <div class="catefruitsvegg">
      <ul><li class="catfruitsvegg"><a href="#fruits"><p>Get up to 20% off</p><figure class="cat1"><img src="./fruits.png" height="220px" width="320px"></figure><div><center>Fruits</center></div></a></li>
          <li class="catfruitsvegg"><a href="#veggies"><p>Get up to 20% off</p><figure class="cat1"><img src="./vegetables.png" height="220px" width="320px"></figure><div><center>Veggetables</center></div></a></li>
      </ul>
  </div>
</section>                      
   <section class="kf">
    <form action="querryprocess.php" name="itrs" style="font-family:Georgia, 'Times New Roman', Times, serif">
      <div class="contactI">
      <h1 style="color:white;font-family:'Cochin';font-style:italic">Query-Contact Information</h1><br>
      <label class="cl1">Name: </label><input type="text" name="first_name" placeholder="First Name" required class="c1">&nbsp;<input type="text" placeholder="Middle Name" required name="middle_name" class="c1">&nbsp;<input type="text" name="last_name" placeholder="Last Name" required class="c1"><br><br>
      <label for="email" class="cl1">Email: </label><input type="email" placeholder="Enter your e-mail" name="email" required class="c1" pattern="/^\w+([-.]?\w+)*@\w+([-.]?\w+)*\.\w+([-.]\w+)*&#x20b9;/">&nbsp;&nbsp;&nbsp;<label for="phone_num" class="cl1">Phone No. :</label><input type="tel" name="phone_num" placeholder="Mobile Number" maxlength="10" pattern="[0-9]{10}" required class="c1"><br><br>
      <label for="address" class="cl1">Address :</label><input type="text" placeholder="Address" maxlength="300" name="address" class="c1">&nbsp;&nbsp;&nbsp;<label for="pincode" class="cl1">Pin Code:</label><input type="num" MaxLength="6" required class="c1" name="pincode" placeholder="Your area's Pin code" pattern="[0-9]{6}"><br><br>
      <label class="cl1">Query: </label><input type="text" placeholder="Any Suggestion" name="querry" class="c1" required><br><br>
    <input type="submit" name="Su23" value="Send" style="margin-bottom:30px; margin-top:5px; background:rgb(73, 223, 73); border-radius:10px;font-size:20px;font-style:italic; font-family:Georgia; border:2px solid white;padding:5px 20px;color:white"></div>
    </form>
  </section>
  <section id="freesc">
  <div>
    <ul>
    <li><img class="imgt5" width="50" height="60" style="font-size:110px;margin-left:5px;" src="https://img.icons8.com/ios/50/free-shipping.png" alt="free-shipping"/>&nbsp;<i>Free Shipping</i></li>
    <li><img class="imgt5" width="50" height="60" style="font-size:110px" src="https://img.icons8.com/ios/50/card-security.png" alt="card-security"/>&nbsp;<i>Secure Payment</i></li>
    <li><img class="imgt5" width="80" height="70" src="https://img.icons8.com/carbon-copy/100/24-hours-day-support.png" alt="24-hours-day-support"/><i>24/7 Support</i></li>
    </ul>
  </div>
</section>
<section>
<div id="gerl">
  <h2 style="font-family:'Times New Roman', Times, serif;font-weight:bold;color:rgb(29, 33, 87);">About Us</h2>
<p>Welcome to our online store! We are a team of passionate individuals who believe in the power of organic produce. Our mission is to provide you with the freshest, most nutritious fruits and vegetables that are free from harmful chemicals and pesticides.

We work directly with local farmers who share our values and are committed to sustainable farming practices. Our produce is hand-picked and delivered straight to your doorstep, ensuring that you receive the highest quality products.<img src="https://img.etimg.com/thumb/msid-45345896,width-1070,height-580,imgsize-166482,overlay-economictimes/photo.jpg" style="display:flex;width:1000px;height:385px;margin-left:150px;margin-right:10px;border:1px solid black;border-radius:10px;margin-top:5px;">

Our selection includes a wide variety of seasonal fruits and vegetables, as well as pantry staples such as grains, nuts, and seeds. We also offer a range of healthy snacks and beverages to keep you fueled throughout the day.

At our core, we believe that everyone deserves access to fresh, healthy food. That’s why we strive to make our products affordable and accessible to all. We are committed to building a healthier, more sustainable future, one bite at a time.

Thank you for choosing us as your source for organic produce. We look forward to serving you!</p>
<p>organic produce is fresher, free from antibiotics and genetically modified organisms (GMOs), better for the environment, and tastes better than non-organic produce.</p>
</div>
<div class="container-fluid">
<div class="container7"> 
<div class="product-list" id="fruits">
<div class="product">
<img src="https://static.toiimg.com/photo/75271300.cms" width="260px" height="285px">
<h3>Mangoes<sub>(1 Dozen)</sub></h3>
<details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
<h4>&#x20b9;3800 <del style="color:red;font-size:20px;">&#x20b9;4000</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
<button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button><br>
<form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
</div>
<div class="product">
<img src="https://i1.wp.com/pacrimpuree.com/wp-content/uploads/2018/08/Red_Dragon_Fruit_2.jpg?fit=1280%2C853&ssl=1" width="260px" height="285px">
<h3>Dragon Fruits</h3>
<details>Contains:60 colories<br>It promotes wound healing, <br>help to prevent disease</details>
<h4>&#x20b9;280 <del style="color:red;font-size:20px;">&#x20b9;300</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
<button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
<br>
<form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async> </script></form>
</div>
<div class="product">
<img src="https://th.bing.com/th/id/OIP.cB3aeXvSfnt_x-8ac8TCqwHaHa?rs=1&pid=ImgDetMain" width="260px" height="285px">
<h3>Kiwies</h3>
<details>Contains:42 colories<br>Vitamin K interfere<br> with blood thinners</details>
<h4>&#x20b9;200 <del style="color:red;font-size:20px;">&#x20b9;300</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
<button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
<br>
<form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
</div>
<div class="product">
<img src="https://th.bing.com/th/id/OIP.UjJWFFyvjaTVscGftWC8hgHaFt?rs=1&pid=ImgDetMain" width="260px" height="285px">
<h3>Grappes</h3>
<details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
<h4>&#x20b9;35 <del style="color:red;font-size:20px;">&#x20b9;90</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
<button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
<br>
<form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
</div>
<div class="product">
  <img src="https://th.bing.com/th/id/OIP.nJH_au1H8ZGajSHpBxjsfQHaE8?rs=1&pid=ImgDetMain" width="260px" height="285px">
  <h3>Strawberries</h3>
  <details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
  <h4>&#x20b9;650 <del style="color:red;font-size:20px;">&#x20b9;700</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
  <button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
  <br>
  <form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
</div>
<div class="product">
  <img src="https://th.bing.com/th/id/OIP.FRitdsgiPwTF3qBLbvoVzQHaE8?rs=1&pid=ImgDetMain" width="260px" height="285px">
  <h3>Oranges</h3>
  <details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
  <h4>&#x20b9;45 <del style="color:red;font-size:20px;">&#x20b9;50</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
  <button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
  <br>
  <form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
</div>
<div class="product">
  <img src="https://facts.net/wp-content/uploads/2020/11/AdobeStock_174975391-1024x683.jpeg" width="260px" height="285px">
  <h3>Watermelons</h3>
  <details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
  <h4>&#x20b9;100 <del style="color:red;font-size:20px;">&#x20b9;120</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
  <button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
  <br>
  <form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
  </div>
  <div class="product">
    <img src="https://minnetonkaorchards.com/wp-content/uploads/2021/04/Health-Benefits-of-Pineapple.jpg" width="260px" height="285px">
    <h3>Pineapples</h3>
    <details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
    <h4>&#x20b9;90 <del style="color:red;font-size:20px;">&#x20b9;100</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
    <button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
    <br>
    <form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
  </div>
<div class="product" id="veggies">
<img src="https://th.bing.com/th/id/OIP.vgHmFqBDg2pkEyvkw9bl1wHaHa?rs=1&pid=ImgDetMain" width="260px" height="285px">
<h3>Spinach</h3>
<details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
<h4>&#x20b9;20 <del style="color:red;font-size:20px;">&#x20b9;30</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
<button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
<br>
<form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
</div>
<div class="product">
<img src="https://th.bing.com/th/id/OIP.qiuhkVj0G2RB-z6OC0HYPQHaEu?rs=1&pid=ImgDetMain" width="260px" height="285px">
<h3>Cabbage</h3>
<details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
<h4>&#x20b9;100 <del style="color:red;font-size:20px;">&#x20b9;150</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
<button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
<br>
<form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
</div>
<div class="product">
<img src="https://th.bing.com/th/id/OIP.NlbKxgrBn0dLKBQ_rDa-UAHaE8?rs=1&pid=ImgDetMain" width="260px" height="285px">
<h3>Carrot</h3>
<details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
<h4>&#x20b9;40 <del style="color:red;font-size:20px;">&#x20b9;80</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
<button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
<br>
<form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
</div>
<div class="product">
<img src="https://i0.wp.com/cdn-prod.medicalnewstoday.com/content/images/articles/277/277627/bunch-of-fresh-coriander-or-cilantro-on-a-wooden-table.jpg?w=1155&h=1444" width="260px" height="285px">
<h3>Coriander</h3>
<details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
<h4>&#x20b9;40 <del style="color:red;font-size:20px;">&#x20b9;100</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
<button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
<br>
<form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
</div>
<div class="product">
  <img src="https://th.bing.com/th/id/OIP.yBzL6iBdcSxjStxDXEJMWQHaGA?rs=1&pid=ImgDetMain" width="260px" height="285px">
  <h3>Tomato</h3>
  <details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
  <h4>&#x20b9;50 <del style="color:red;font-size:20px;">&#x20b9;100</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
  <button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
  <br>
  <form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
  </div>
  <div class="product">
    <img src="https://th.bing.com/th/id/R.f3b28f91d838b3ec193d6ebf8e37bf21?rik=ly4W0bU6Hsa0Hg&riu=http%3a%2f%2fweknowyourdreams.com%2fimages%2fpotato%2fpotato-12.jpg&ehk=1nQrKD8MqfSDtQ%2bEq6XWl%2fpL%2ftcjhbaUD7rYECzFrNM%3d&risl=&pid=ImgRaw&r=0" width="260px" height="285px">
    <h3>Potato</h3>
    <details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
    <h4>&#x20b9;60 <del style="color:red;font-size:20px;">&#x20b9;130</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
    <button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
    <br>
    <form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
    </div>
    <div class="product">
      <img src="https://th.bing.com/th/id/OIP.P0hkuHieNNKK6YP_WgbvsQHaEo?rs=1&pid=ImgDetMain" width="260px" height="285px">
      <h3>Mashroom</h3>
      <details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
      <h4>&#x20b9;200 <del style="color:red;font-size:20px;">&#x20b9;300</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:rgb(74, 160, 4);">Discount</blink></h4>
      <button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
      <br>
      <form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
    </div>
    <div class="product">
        <img src="https://img.freepik.com/premium-photo/closeup-corn-cobs-corn-plantation-field-generative-ai_865659-6749.jpg" width="260px" height="285px">
        <h3>Corn</h3>
        <details>Contains:99 colories<br>Mangoes are source of <br>carbohydrates,vitamin C.</details>
        <h4>&#x20b9;150 <del style="color:red;font-size:20px;">&#x20b9;250</del>&nbsp;<blink class="blinkr" style="font-size:10px;font-family:Arial, Helvetica, sans-serif;color:green;">Discount</blink></h4>
        <button type="submit" class="addcartb" style="background:rgb(255, 255, 255);padding:6px 35px;border-radius:2px;color:rgb(29, 33, 87);justify-content: center;">Add to Cart</button>
        <br>
        <form style="margin-left:40px;"><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_NPeoqOz7hm3P0C" async></script></form>
    </div>
</div>
</div>
<button id="bmore"><a style="text-decoration: none;" href="Subscribe.html">More</a></button>
</div>
</section>
<div>
  <div class="card-list">
    <a href="oc.php" class="card-item">
        <img src="developer.jpg" alt="Card Image">
        <span class="developer">Developer</span>
        <h3>Omkar Chavan</h3>
    </a>
    <a href="cg.php" class="card-item">
        <img src="designer.jpg" alt="Card Image">
        <span class="designer">Designer</span>
        <h3>Chetan Ghadashi</h3>
    </a>
    <a href="vc.php" class="card-item">
        <img src="editor.jpg" alt="Card Image">
        <span class="editor">Editor</span>
        <h3>Varun Chalke</h3>
    </a>
    <a href="pc.php" class="card-item">
      <img src="https://www.bluecamroo.com/content/images/Steps%20in%20Project%20Management%20Process.jpg" alt="Card Image">
      <span class="developer">Project Manager</span>
      <h3>Paras Chavan</h3>
  </a>
</div>
<div style="margin:5px;border:2px solid blue;">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d242118.1700623942!2d73.69815214410158!3d18.524545038215777!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bf2e67461101%3A0x828d43bf9d9ee343!2sPune%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1707316926494!5m2!1sen!2sin" frameborder="0" width="1329px" height="500px"  allowfullscreen></iframe>
        </div>
</div>
  <footer class="footer">
        <div class="footer-row">
          <div class="footer-col">
            <h4 style="font-size:30px; font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;"><b>PCOV <span style="color:rgb(73, 223, 73)">Organics</span></b></h4>
            <ul class="links" id="contactus">
              <li><a href="https://www.indiapost.gov.in/MBE/Pages/Content/Speed-Post.aspx"><i class='fas fa-building' style='font-size:15px; color:white'>&nbsp;</i>34 PCOV Building 415803</a></li>
              <li><a href="mailto:pcovorganics@gmail.com? &cc=p-arasc@outlook.com &bcc=p_arasc@yahoo.com &subject=Contact Us"><i class='far fa-envelope-open' style='font-size:15px;color:white;'>&nbsp;</i>pcovorganics@outlook.com</a></li>
              <li style="color:white"> <a href="callto:+91 7776048332"><i class='fas fa-phone' style='font-size:15px'>&nbsp;</i>(+91) 7776048332</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Explore</h4>
            <ul class="links">
              <li><a href="#gerl">About US</a></li>
              <li><a href="Subscribe.html">Subscription</a></li>
              <li><a href="Subscribe.html">Services</a></li>
              <li><a href="Subscribe.html">Demanding Products</a></li>
              <li><a href="Subscribe.html">Collection</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Legal</h4>
            <ul class="links">
              <li><a href="agreement.html" target="_self" id="agreement">Customer Agreement</a></li>
              <li><a href="Subscribe.html">Privacy Policy</a></li>
              <li><a href="https://www.tataagrico.com/">Agro-Kit</a></li>
              <li><a href="https://www.quickheal.co.in/home-users?utm_source=bing&utm_medium=cpc&utm_campaign=LS_Generic_TIS_Exact_1.12.23&utm_adgroup=Top_performing_kw%27s_Exact&utm_term=computer%20protection&msclkid=1865c61e010b136794c4a3b2288af8dd">Security</a></li>
              <li><a href="https://www.bighaat.com/">Agro-Products</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Newsletter</h4>
            <p>
              Subscribe to our newsletter for a weekly dose
              of news, updates, helpful tips, and
              exclusive offers.
            </p>
            <form action="Subscribe.html">
              <input type="email" placeholder="Your email" onfocus="this.placeholder=''" 
                        onblur="this.placeholder='Your email'" required pattern="/^\w+([-.]?\w+)*@\w+([-.]?\w+)*\.\w+([-.]\w+)*&#x20b9;/">
              <button type="submit" onclick="validemail()">SUBSCRIBE</button>
            </form>
            <div class="fooicons">
              <a href="https://www.facebook.com/"><i class="fa-brands fa-facebook-f"></i></a>
              <a href="https://twitter.com/"><i class="fa-brands fa-twitter"></i></a>
              <a href="https://www.linkedin.com/login"><i class="fa-brands fa-linkedin"></i></a>
              <a href="https://github.com/signup?ref_cta=Sign+up&ref_loc=header+logged+out&ref_page=%2F%3Cuser-name%3E&source=header"><i class="fa-brands fa-github"></i></a>
              <a href="https://www.amazon.in/ap/register?showRememberMe=true&openid.pape.max_auth_age=0&openid.return_to=https%3A%2F%2Fwww.amazon.in%2F%3F_encoding%3DUTF8%26adgrpid%3D1322714095756137%26hvadid%3D82669897710514%26hvbmt%3Dbe%26hvdev%3Dc%26hvlocint%3D%26hvlocphy%3D149814%26hvnetw%3Do%26hvqmt%3De%26hvtargid%3Dkwd-82670512756912%253Aloc-90%26hydadcr%3D14453_2334184%26ref%3Dpd_sl_7qhce485bd_e%26tag%3Dmsndeskabkin-21%26ref_%3Dnav_em_hd_re_signin&prevRID=MPT5Y3SGE59GW502B3AM&openid.identity=http%3A%2F%2Fspecs.openid.net%2Fauth%2F2.0%2Fidentifier_select&openid.assoc_handle=inflex&openid.mode=checkid_setup&prepopulatedLoginId=&failedSignInCount=0&openid.claimed_id=http%3A%2F%2Fspecs.openid.net%2Fauth%2F2.0%2Fidentifier_select&pageId=inflex&openid.ns=http%3A%2F%2Fspecs.openid.net%2Fauth%2F2.0"><i class="fab fa-amazon"></i></a>
            </div>
          </div>
        </div>
        <div style="color:white;font-family:cambria;text-align:center; font-size:18px;margin-bottom:10px;">CopyRights & Trademark Reserved BY PCOV Organics.</div>
    </footer>
    </body>
</html>