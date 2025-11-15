<?php
    session_start();
    include("connection.php");
    if($_SERVER['REQUEST_METHOD']=="POST"){
        $email = $_POST['email'];
        $query = "INSERT INTO `carcorridor`.`block` (`id`,`email`) VALUES (NULL , '$email')";
        mysqli_query($conn,$query);
        $sql = "DELETE FROM `carcorridor`.`users` WHERE email ='$email'";
        mysqli_query($conn,$sql);
    }
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Page</title>
    <link rel="stylesheet" href="adminmain.css">
</head>

<body>
    <script>
        if ( window.history.replaceState ) {
          window.history.replaceState( null, null, window.location.href );
        }
    </script>
    <div id="nevimage">
        <div id="nevbar">
            <div id="title">
                <h1><b style="color: red;">C</b>ar<b style="color: red;">C</b>orridor</h1>
            </div>
            <div id="profilebox">
                <button id="Profile"></button>
                <div id="Account">
                    <label id="usernameText">USERNAME</label><br>
                    <div id="username" style="color:black;"><?php echo "admin";?></div><br>
                    <label id="emailText" >EMAIL</label><br>
                    <div id="email" style="color:black;"><?php echo "admin@gmail.com";?></div>
                    <form method="post" action="logout.php"><button id="logout">LogOut</button></form>
                </div>
            </div>
            <div id="hrline"></div>
        </div>
    </div>
    </div>
    <div id="panel">
          <a href="adminmain.php"><button id="manageuser">Users</button><br></a>
          <a href="manageoldcar.php"><button id="oldcars" onclick="">Manage OldCars</button></a>
          <a href="managenewcar.php"><button id="newcars">Manage CarDetails</button></a>
          <a href="managereports.php"><button id="reports">Reports</button></a>
    </div>
    <div id="search">
        <form method="get">
        <input type="text" id="searchbox" placeholder="Search User" name="searchbox">
        <button id="searchbutton">Search</button>
        </form>
    </div>
    <div id="display">
        <?php
        if(!empty($_GET) && $_SERVER['REQUEST_METHOD'] == 'GET'){
            $search = $_GET['searchbox'];
            if($search == ''){
                $query = "SELECT * FROM `carcorridor`.`users`";  
            }
            else{
                $query = "SELECT * FROM `carcorridor`.`users` where username = '$search'"; 
            }
        }
        else{
            $query = "SELECT * FROM `carcorridor`.`users`";  
        }
        $query_run = mysqli_query($conn,$query);
        $check_user = mysqli_num_rows($query_run)>0;
        if($check_user){
        $count=1;
        while($row = mysqli_fetch_array($query_run)){
        ?>
        <form method="post">
        <div id="line"> 
            <div id="numberframe"><?php echo $count++;?></div>
            <div id="nameframe"><?php echo $row['username']?></div>
            <div id="emailframe"><?php echo $row['email']?></div>
            <div id="mobileframe"><?php echo $row['mobile']?></div>
            <div id="cityframe"><?php echo $row['city']?></div>
            <input type="text" style="visibility:hidden;position:absolute;" name="email" value="<?php echo $row['email']?>">
            <button id="block" type="submit">Block</button>
        </div>
        </form>
        <?php
            }
        }
        else{
            echo "No User Found";
        }
        ?>     
    </div>
</body>

</html>