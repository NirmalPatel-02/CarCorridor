<?php
    include("connection.php");
    if($_SERVER['REQUEST_METHOD']=="POST"){
        $id = $_POST['id'];
        $query = "DELETE FROM `carcorridor`.`sellcars` WHERE id = '$id'";
        mysqli_query($conn,$query);
    }
    function moneyFormatIndia($num) {
        $explrestunits = "" ;
        if(strlen($num)>3) {
            $lastthree = substr($num, strlen($num)-3, strlen($num));
            $restunits = substr($num, 0, strlen($num)-3); // extracts the last three digits
            $restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
            $expunit = str_split($restunits, 2);
            for($i=0; $i<sizeof($expunit); $i++) {
                // creates each of the 2's group and adds a comma to the end
                if($i==0) {
                    $explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
                } else {
                    $explrestunits .= $expunit[$i].",";
                }
            }
            $thecash = $explrestunits.$lastthree;
        } else {
            $thecash = $num;
        }
        return $thecash; // writes the final format where $currency is the currency symbol.
    }
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Page</title>
    <link rel="stylesheet" href="manageoldcar.css">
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
        <input type="text" id="searchbox" placeholder="Search User" name="searchbox">
        <button id="searchbutton">Search</button>
        </form>
    </div>
    <div id="display">
        <?php
        if(!empty($_GET) && $_SERVER['REQUEST_METHOD'] == 'GET'){
            $search = $_GET['searchbox'];
            if($search == ''){
                $query = "SELECT * FROM `carcorridor`.`sellcars`";  
            }
            else{
                $query = "SELECT * FROM `carcorridor`.`sellcars` where carname = '$search'"; 
            }
        }
        else{
            $query = "SELECT * FROM `carcorridor`.`sellcars`";  
        }
        $query_run = mysqli_query($conn,$query);
        $check_user = mysqli_num_rows($query_run)>0;
        if($check_user){
        $count = 1;
        while($row = mysqli_fetch_array($query_run)){
        ?>
        <form method="post">
        <div id="line"> 
            <img src="<?php echo $row['img']?>" id="image">
            <div id="nameframe"><?php echo $row['carname']?></div>
            <div id="emailframe"><?php echo $row['brand']?></div>
            <div id="priceframe"><?php echo 'RS '.moneyFormatIndia($row['price'])?></div>
            <div id="bywhoframe"><?php echo "Seller :".$row['seller']?></div>
            <input type="text" style="visibility:hidden;position:absolute;" name="id" value="<?php echo $row['id']?>">
            <button id="block" type="submit">Delete</button>
        </div>
        </form>
        <?php
            }
        }
        else{
            echo "No Car Found";
        }
        ?>     
    </div>
</body>

</html>