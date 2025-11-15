<?php 
    session_start();
    $id = $_SESSION['new'];
    include("connection.php");
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $type = $_POST['type'];
        $sender = $_POST['id'];
        $description = $_POST['desc']; 
        if($type == 'Select Type Of Report'){
            $type = 'Unknown';
        }
        $sql = "INSERT INTO `carcorridor`.`reports`(`id`, `type`, `person`, `description`) VALUES (NULL,'$type','$sender','$description')";
        mysqli_query($conn,$sql);
        echo '<script>alert("Report Sent Successfully")</script>';
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="reports.css">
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
        <a id="header">Send Reports</a>
        <form method="post">
            <select id="type" name="type">
                <option>Select Type Of Report</option>
                <option>Technical Problems</option>
                <option>Bugs</option>
                <option>Feature Requests</option>
                <option>Scam</option>
                <option>Feedback</option>
            </select>
            <textarea id="disc" name="desc" placeholder="Enter Description Or Details"></textarea>
            <input style="visibility: hidden;position:absolute;" value="<?php echo $id;?>" name="id">
            <button type="submit" id="submit">Submit</button>
        </form>
    </body>
</html>