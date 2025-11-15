<?php 
session_start();
$id = $_SESSION['new'];
include("connection.php");
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="aboutus.css">
    </head>
    <body>
        <script>
        if ( window.history.replaceState ) {
          window.history.replaceState( null, null, window.location.href );
        }
        </script>
        <div id="nevimage">
        <div id="nevbar">
            <div id="title"><h1><b style="color: red;">C</b>ar<b style="color: red;">C</b>orridor</h1></div>
            <div id="profilebox">
                <button id="Profile"></button>
                <div id="Account">
                    <label id="usernameText">USERNAME</label><br>
                    <div id="username" style="color:black;"><?php echo $_SESSION['username']?></div><br>
                    <label id="emailText" >EMAIL</label><br>
                    <div id="email" style="color:black;"><?php echo $_SESSION['email']?></div>
                    <form method="post" action="logout.php"><button id="logout">LogOut</button></form>
                </div>
            </div>
            <div id="tag">
              <a href="Main.php"><div id="HomeBG"><div id="Home" style="color:white;">Home</div></div></a>
                <div id="BuyBG"><div id="Buy">Buy Cars</div>
                    <div id="buyoption">
                        <a href="ExploreNewCars.php" style="text-decoration: none;color:black;"><option id="buynewcar">Buy New Cars</option><a><hr>
                        <a href="buyoldcars.php" style="text-decoration: none;color:black;"><option id="buyoldcar">Buy Old Cars</option></a><hr>
                        <a href="comparecar.php" style="text-decoration: none;color:black;"><option id="comparecar">Compare Cars</option></a><hr>
                        <a href="trade_history.php" style="text-decoration: none;color:black;"><option id="buyinghistory">Buying History</option></a>
                    </div>
                </div>
                <div id="SellBG"><div id="Sell">Sell Cars</div>
                    <div id="selloption">
                        <a href="sellmycars.php" style="text-decoration: none;color:black;"><option id="sellmycar">Seller Portal</option></a>
                    </div>
                </div>
                <a href="reports.php" style="color: white;"><div id="InfoBG" ><div id="Info">Reports</div></div></a>
                <a  href="aboutus.php" style="color: white;"><div id="ServicesBG" ><div id="Services">AboutUs</div></div></a>
            </div>  
            <div id="hrline"></div> 
            </div>
        </div>
        <a id="header">About Us</a>
        <div id="details" >
            <p style="text-indent: 30px;">An innovative automotive marketplace designed to make buying, selling, and exploring vehicles easier than ever. This project was born as part of a college initiative, combining passion for technology with the automotive industry to create a platform that simplifies the car trading experience.
            </p>
            <p style="text-indent: 30px;">
            Our mission is to bridge the gap between buyers and sellers, providing a user-friendly, reliable, and efficient platform. Whether you’re looking for your dream car or trying to sell your vehicle quickly, CarCorridor offers the tools to connect people in meaningful ways.
            </p>
            <p style="font-weight:bold;">
            Why We Created This Platform :
            </p>
            <p style="text-indent: 30px;">
            We recognized the challenges people face when navigating the automotive market, from lack of transparency to inefficient communication. CarCorridor aims to address these issues by:
            </p>
            <p style="text-indent: 30px;">
            Offering detailed vehicle listings.
            </p>
            <p style="text-indent: 30px;">
            Providing search and filter options.
            </p>
            <p style="text-indent: 30px;">
            Providing Trade based communication between buyers and sellers.
            </p>
            <p style="font-weight:bold;">
                Contact Info.
            </p>
            <p style="text-indent: 30px;">Mobile No :+918140637181</p>
            <p style="text-indent: 30px;">Email : carcorridor02@gmail.com</p>
        </div>
    </body>
</html>