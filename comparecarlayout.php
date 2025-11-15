<?php
    include("connection.php");
    $brand = $_POST['brand'];
    $carname=$_POST['carname'];
    $checkbrand = $_POST['checkbrand'];
    $checkcarname=$_POST['checkcarname'];
    if($checkcarname == 'Select Car Name' || $carname == 'Select Car Name'){
        echo '<script>alert("Please Choose Car Name")</script>';
        header("Location:comparecar.php");
    }
    else if($brand == 'Select Brand'|| $checkbrand == 'Select Brand'){
        echo '<script>alert("Please Choose Brand Name")</script>';
        header("Location:comparecar.php");
    }
    else{
        $query = "SELECT * FROM `carcorridor`.`cars` where brand = '$brand' and carname = '$carname'";
        $query_run = mysqli_query($conn,$query);
        $row = mysqli_fetch_array($query_run);
        $query_two = "SELECT * FROM `carcorridor`.`cars` where brand = '$checkbrand' and carname = '$checkcarname'";
        $query_run_two = mysqli_query($conn,$query_two);
        $row_two = mysqli_fetch_array($query_run_two);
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
        <style>
            div{
                font-family: 'Trebuchet MS';
            }
            #carnamefame{
                width: 250px;
                height: 23px;
                border: 0px;
                margin-left: 30px;
                margin: 5px;
                font-size:medium;
            }
            #textonly{
                height:550px ;
                width: 230px;
                position: absolute;
                border: 0px;
                top: 70px;
                left: 42%;
                border: 0px solid black;
                padding-top: 125px;
                text-align: center;
            }
            #data{
                height:550px ;
                width: 230px;
                position: absolute;
                border: 0px;
                top: 70px;
                left: 17%;
                border: 0px solid black;
                padding-top: 125px;
                text-align: center;
            }
            #seconddata{
                height:550px ;
                width: 230px;
                position: absolute;
                border: 0px;
                top: 70px;
                left: 67%;
                border: 0px solid black;
                padding-top: 125px;
                text-align: center;
            }
            #closedetails{
                width:40px;
                height:40px;
                background-color:lightcoral;
                border-radius:5px;
                position:absolute;
                top:35px;
                right:45px;
                z-index:5;
                font-weight: bold;
                font-size: large;
            }
            #closedetails:hover{
                transform: scale(1.05);
            }
            #firstcarimage{
                width:200px;height:120px;margin:30px;border:1px solid black;border-radius:5px;
                margin-left: 242px;
            }
            #secondcarimage{
                width:200px;height:120px;margin:30px;border:1px solid black;border-radius:5px;
                margin-left: 542px;
            }
            #advice{
                color: white;
                border-radius: 5px;
                position: absolute;
                top: 620px;
                left: 280px;
                width: 1000px;
                height: 40px;
                background:linear-gradient(to right , blue , purple );
                color: white;
                font-size: large;
                border: 0px;
                box-shadow: 1px 1px 1px black;
                cursor: pointer;
            }
            #advice:hover{
                transform: scale(1.01);
            }
            #adviceframe{
                border: 2px solid black;
                z-index: 3;
                position: absolute;
                width: 900px;
                height: 460px;
                top: 120px;
                left:320px;
                border-radius: 5px;
                background:linear-gradient(to bottom right , gray , black);
                border:0px;
            }
            #adviceclose{
                position: absolute;
                right:-5px;
                top:-5px;
                background-color: lightcoral;
                border-radius: 2px;
                z-index: 5;
                width: 35px;
                height: 35px;
                border:0px;
                font-weight: bold;
                border-radius: 2px;
            }
            #adviceclose:hover{
                transform: scale(1.05);
            }
            li{
                margin-bottom: 8px;
            }
        </style>
    </head>
    <body style="background-color: silver;">
        <div id="panel" style="margin: 40px;width:1435px;height:650px;border-radius: 10px;box-shadow:2px 2px 4px;background-color:white;">
        <div style="display: flex;"><img src="<?php echo $row['img']; ?>" id="firstcarimage">
        <img src="<?php echo $row_two['img']; ?>" id="secondcarimage"></div>
        <div id="textonly">
            <div id="carnamefame">
                <a style="font-weight:bold;">- Car Name -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Brand -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Engine -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Power -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Torque -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Transmission -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Mileage -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Fuel Type -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Cylinder -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Sitting Capacity -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php if($row['fuel'] =='Petrol'){
                                                    echo "- Fuel Capacity -";
                                                    } 
                                                    else if($row['fuel'] =='Battery Electric Vehicle'){
                                                        echo "- Battery Capacity -";
                                                    }
                                                    else if($row['fuel'] =='Diesel'){
                                                        echo "- Fuel Capacity -";
                                                    }
                                                    else{
                                                        echo "- Fuel Capacity -";
                                                    } ?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Steering -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Airbag -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Ac -</a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;">- Price -</a>
            </div>
        </div>
        <div id="data">
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row['carname'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row['brand'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php if($row['fuel'] =='Petrol'){
                                                    echo $row['engine']."cc";
                                                    } 
                                                    else if($row['fuel'] =='Battery Electric Vehicle'){
                                                        echo '-';
                                                    }
                                                    else if($row['fuel'] =='Diesel'){
                                                        echo $row['engine']."cc";
                                                    }
                                                    else{
                                                        echo $row['engine']."cc";
                                                    }?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row['power']."bph";?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row['torque']."Nm";?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row['transmission'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php if($row['fuel'] =='Petrol'){
                                                    echo $row['mileage']."kmpl";
                                                    } 
                                                    else if($row['fuel'] =='Battery Electric Vehicle'){
                                                        echo $row['mileage']."km";
                                                    }
                                                    else if($row['fuel'] =='Diesel'){
                                                        echo $row['mileage']."kmpl";
                                                    }
                                                    else{
                                                        echo $row['mileage']."kmpl";
                                                    }?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row['fuel'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row['cylinder'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row['capacity'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php if($row['fuel'] =='Petrol'){
                                                    echo $row['fuelcapacity']."liter";
                                                    } 
                                                    else if($row['fuel'] =='Battery Electric Vehicle'){
                                                        echo $row['fuelcapacity']."kwh";
                                                    }
                                                    else if($row['fuel'] =='Diesel'){
                                                        echo $row['fuelcapacity']."liter";
                                                    }
                                                    else{
                                                        echo $row['fuelcapacity']."liter";
                                                    }?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row['steering'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row['airbag'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row['ac'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo "Rs ".moneyFormatIndia($row['price']);?></a>
            </div>
            </div>
        </div>
        <div id="seconddata">
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row_two['carname'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row_two['brand'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php if($row_two['fuel'] =='Petrol'){
                                                    echo $row_two['engine']."cc";
                                                    } 
                                                    else if($row_two['fuel'] =='Battery Electric Vehicle'){
                                                        echo '-';
                                                    }
                                                    else if($row_two['fuel'] =='Diesel'){
                                                        echo $row_two['engine']."cc";
                                                    }
                                                    else{
                                                        echo $row_two['engine']."cc";
                                                    }?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row_two['power']."bph";?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row_two['torque']."Nm";?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row_two['transmission'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php if($row_two['fuel'] =='Petrol'){
                                                    echo $row_two['mileage']."kmpl";
                                                    } 
                                                    else if($row_two['fuel'] =='Battery Electric Vehicle'){
                                                        echo $row_two['mileage']."km";
                                                    }
                                                    else if($row_two['fuel'] =='Diesel'){
                                                        echo $row_two['mileage']."kmpl";
                                                    }
                                                    else{
                                                        echo $row_two['mileage']."kmpl";
                                                    }?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row_two['fuel'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row_two['cylinder'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row_two['capacity'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php if($row_two['fuel'] =='Petrol'){
                                                    echo $row_two['fuelcapacity']."liter";
                                                    } 
                                                    else if($row_two['fuel'] =='Battery Electric Vehicle'){
                                                        echo $row_two['fuelcapacity']."kwh";
                                                    }
                                                    else if($row_two['fuel'] =='Diesel'){
                                                        echo $row_two['fuelcapacity']."liter";
                                                    }
                                                    else{
                                                        echo $row_two['fuelcapacity']."liter";
                                                    }?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row_two['steering'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row_two['airbag'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo $row_two['ac'];?></a>
            </div>
            <div id="carnamefame">
                <a style="font-weight:bold;"><?php echo "Rs ".moneyFormatIndia($row_two['price']);?></a>
            </div>
        </div>  
        <div id="adviceframe">
            <div style="border: 0px solid white;margin:50px;width:800px;height:400px;margin-top:30px;color:white;">
            <?php
            $carone=0;
            $cartwo=0;
            if($row['engine']>$row_two['engine']){
                $carone++;
            ?>
                <li>The <?php echo $row['carname'];?> boasts a more powerful engine, delivering a smoother and faster driving experience, while the <?php echo $row_two['carname'];?>  offers a smaller, more fuel-efficient engine for daily commuting.</li>
            <?php
            }
            else{
                $cartwo++;
            ?>
            <li>The <?php echo $row_two['carname'];?> boasts a more powerful engine, delivering a smoother and faster driving experience, while the <?php echo $row['carname'];?>  offers a smaller, more fuel-efficient engine for daily commuting.</li>
            <?php
            }
            ?>
            <?php
            if($row['power']>$row_two['power']){
                $carone++;
            ?>
                <li>For superior performance and quicker acceleration, <?php echo $row['carname'];?> delivers more horsepower than <?php echo $row_two['carname'];?>, but if you prefer a balance of power and economy, <?php echo $row_two['carname'];?> might be the better option</li>
            <?php
            }
            else{
                $cartwo++;
            ?>
            <li>For superior performance and quicker acceleration, <?php echo $row_two['carname'];?> delivers more horsepower than <?php echo $row['carname'];?>, but if you prefer a balance of power and economy, <?php echo $row['carname'];?> might be the better option</li>
            <?php
            }
            ?>
            <?php
            if($row['torque']>$row_two['torque']){
                $carone++;
            ?>
                <li>If you need more torque for towing or tackling steep roads, <?php echo $row['carname'];?> has the advantage. On the other hand, <?php echo $row_two['carname'];?>'s torque is suitable for everyday driving without the extra power.</li>
            <?php
            }
            else{
                $cartwo++;
            ?>
            <li>If you need more torque for towing or tackling steep roads, <?php echo $row_two['carname'];?> has the advantage. On the other hand, <?php echo $row['carname'];?>'s torque is suitable for everyday driving without the extra power.</li>
            <?php
            }
            ?>
            <?php
            if($row['mileage']>$row_two['mileage']){
                $carone++;
            ?>
                <li><?php echo $row['carname'];?> offers better fuel efficiency, helping you save more on fuel costs, while <?php echo $row_two['carname'];?> consumes more fuel but delivers stronger performance.</li>
            <?php
            }
            else{
                $cartwo++;
            ?>
            <li><?php echo $row_two['carname'];?> offers better fuel efficiency, helping you save more on fuel costs, while <?php echo $row['carname'];?> consumes more fuel but delivers stronger performance.</li>
            <?php
            }
            ?>
            <?php
            if($row['capacity']>$row_two['capacity']){
                $carone++;
            ?>
                <li><?php echo $row['carname'];?> is ideal for larger families or groups with its <?php echo $row['capacity'];?> seats, whereas <?php echo $row_two['carname'];?> is more suited for smaller groups or individuals with its <?php echo $row_two['capacity'];?>seats.</li>
            <?php
            }
            else if($row['capacity']<$row_two['capacity']){
                $cartwo++;
            ?>
            <li><?php echo $row_two['carname'];?> is ideal for larger families or groups with its <?php echo $row_two['capacity'];?> seats, whereas <?php echo $row['carname'];?> is more suited for smaller groups or individuals with its <?php echo $row['capacity'];?>seats.</li>
            <?php
            }
            else{
                $carone++;
                $cartwo++;
            ?>
                <li><?php echo $row['carname'];?>And <?php echo $row_two['carname'];?> both car have same number of seats </li>
            <?php
            }
            ?>
            <?php
            if($row['fuelcapacity']>$row_two['fuelcapacity']){
                $carone++;
            ?>
                <li><?php echo $row['carname'];?>'s larger fuel tank offers greater convenience for long-distance driving, allowing you to cover more miles between refueling stops and reducing the hassle during road trips.</li>
            <?php
            }
            else{
                $cartwo++;
            ?>
            <li><?php echo $row_two['carname'];?>'s larger fuel tank offers greater convenience for long-distance driving, allowing you to cover more miles between refueling stops and reducing the hassle during road trips.</li>
            <?php
            }
            ?>
            <?php
            if($row['price']>$row_two['price']){
                $cartwo++;
            ?>
                <li><?php echo $row_two['carname'];?> is significantly more affordable than <?php echo $row['carname'];?> , making it a better choice for budget-conscious buyers who prioritize low upfront costs over additional features or performance.</li>
            <?php
            }
            else{
                $carone++;
            ?>
            <li><?php echo $row['carname'];?> is significantly more affordable than <?php echo $row_two['carname'];?> , making it a better choice for budget-conscious buyers who prioritize low upfront costs over additional features or performance.</li>
            <?php
            }
            ?>
            <?php
                if($row['price']>($row_two['price']*2)){
                    $cartwo++;
                }
                else if($row_two['price']>($row['price']*2)){
                    $carone++;
                }
                else{
                    
                }
            ?>
            <li style="font-size: large;margin-top:25px;"><?php echo $row['carname']?> Score : <?php echo $carone?> </li>
            <li style="font-size: large;"><?php echo $row_two['carname']?> Score : <?php echo $cartwo?> </li>
            </div>
            <button id="adviceclose" onclick="closeadvice()">X</button>
        </div>
        <button id="advice" type="submit" onclick="visibleadvice()">Get Advice..</button>
        </div>
    <script>
        document.getElementById('adviceframe').style.visibility = "hidden";
        function visibleadvice(){
            document.getElementById('adviceframe').style.visibility = "visible";
        }
        function closeadvice(){
            document.getElementById('adviceframe').style.visibility = "hidden";
        }
    </script>
    </body>
</html>