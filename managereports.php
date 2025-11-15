<?php
    include("connection.php");
    if($_SERVER['REQUEST_METHOD']=="POST"){
        $email = $_POST['id'];
        $sql = "DELETE FROM `carcorridor`.`users` WHERE email ='$email'";
        mysqli_query($conn,$sql);
    }
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Page</title>
    <link rel="stylesheet" href="managereports.css">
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
        <input type="text" id="searchbox" placeholder="Search Type Of Report" name="searchbox">
        <button id="searchbutton">Search</button>
        </form>
    </div>
    <div id="display">
        <?php
        if(!empty($_GET) && $_SERVER['REQUEST_METHOD'] == 'GET'){
            $search = $_GET['searchbox'];
            if($search == ''){
                $query = "SELECT * FROM `carcorridor`.`reports`";  
            }
            else{
                $query = "SELECT * FROM `carcorridor`.`reports` where type = '$search'"; 
            }
        }
        else{
            $query = "SELECT * FROM `carcorridor`.`reports`";  
        }
        $query_run = mysqli_query($conn,$query);
        $check_user = mysqli_num_rows($query_run)>0;
        if($check_user){
        $count=1;
        while($row = mysqli_fetch_array($query_run)){
        ?>
        <form method="post">
        <div id="line"> 
            <div style="display: flex;">
            <div id="numberframe"><?php echo $count++;?></div>
            <div id="nameframe"><?php echo $row['type']?></div>
            <div id="senderframe"><?php echo 'By Id '.$row['person']?></div>
            </div>
            <div style="display: flex;">
            <div id="emailframe"><?php echo $row['description']?></div>
            <input value="<?php echo $row['id'];?>" name="id" style="visibility: hidden;position:absolute">
            <button id="block" type="submit">Delete</button>
            </div>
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