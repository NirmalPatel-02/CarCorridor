<?php   
    session_start();
    include("connection.php");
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
        <title>CarConnect</title>
        <link rel="stylesheet" href="Newcar.css">
        <script>
            if ( window.history.replaceState ) {
          window.history.replaceState( null, null, window.location.href );
        }
        function configureDropDownLists(brand, carname) {
            var Aston_Martin = ['Select Car Name','DBS Superleggera', 'DB11', 'Vantage','DBX','Valkyrie'];
              var Audi = [
                'Select Car Name',
              'A3',
              'A4',
              'A6',
              'A7',
              'A8',
              'Q2',
              'Q3',
              'Q5',
              'Q7',
              'Q8',
              'S4',
              'S5',
              'S6',
              'S7',
              'RS3',
              'RS5',
              'RS6',
              'RS7',
              'e-tron',
              'e-tron Sportback',
              'TT',
              'R8',
              ];
              var BMW = [
                'Select Car Name',
              '2 Series',
              '3 Series',
              '4 Series',
              '5 Series',
              '6 Series',
              '7 Series',
              '8 Series',
              'X1',
              'X2',
              'X3',
              'X4',
              'X5',
              'M3',
              'M4',
              'M5',
              'M8',
              ];
              var Bugatti =[
                'Select Car Name',
                'Bugatti Chiron',
                 'Chiron Sport',
                 'Chiron Super Sport 300+',
                 ];
                var Citroen = [
                'Select Car Name',
                'Citroën C3',
                'Citroën eC3 (Electric)',
                'Citroën C3 Aircross',
                'Citroën C5 Aircross',
                'Citroën Basalt (Upcoming)',
                ];
                var Datsun =[
                'Select Car Name',
                    'Go',
                    'redi-Go'
                ];
                var Ferrari = [
                'Select Car Name',
                'Ferrari SF90 Stradale',
                'Ferrari SF90 Spider',
                'Ferrari 296 GTB',
                'Ferrari 12Cilindri',
                'Ferrari 812 Competizione',
                'Ferrari Monza SP2',
                'Ferrari F8 Tributo',
                'Ferrari GTC4Lusso',
                'FerrariRomaSpider'
                ];
                var Fiat  =  [
                'Select Car Name',
                'Fiat 500',
                'Fiat Panda',
                'Fiat Tipo',
                'Fiat 600 (2023)',
                ];
                var Force = [
                'Select Car Name',
                'Gurkha',
                'Trax Cruiser',
                'Urbania',
                'Trax',
                ];
                var Ford = [
                'Select Car Name',
                'Ford Mustang', 
                'Ford Mustang Mach-E', 
                'Ford Endeavour', 
                ];
                var Haval= [
                'Select Car Name',
                'Haval H2',
                'Haval H6',
                'Haval H9',
                'Haval F5',
                'Haval F7',
                'Haval Vision 2025'
                ];
                var Honda = [
                'Select Car Name',
                'Honda Accord',
                'Honda Civic',
                'Honda CR-V',
                'Honda HR-V',
                'Honda City',
                'Honda Amaze',
                'Honda Elevate',
                'Honda WR-V'
                ];
                var Hyundai = [
                'Select Car Name',
                'Accent',
                'Elantra',
                'Sonata',
                'Loniq',
                'I30',
                'I20',
                'Elantra GT',
                'Hyundai Veloster',
                ];
                var Isuzu =[
                'Select Car Name',
                'Isuzu D-Max',
                'Isuzu MU-X',
                'Isuzu V-Cross',
                'Isuzu S-CAB',
                'Isuzu S-CAB Z',
                'Isuzu Hi-Lander'
                ];
                var Jaguar =[
                'Select Car Name',
                'Jaguar E-Pace',
                'Jaguar F-Pace',
                'Jaguar I-Pace',
                'Jaguar XE',
                'Jaguar XF',
                'Jaguar F-Type',
                'Jaguar XJ'
                ];
                var Jeep = [
                'Select Car Name',
                'Jeep Compass',
                'Jeep Wrangler',
                'Jeep Grand Cherokee',
                'Jeep Meridian',
                'Jeep Avenger (upcoming)'
                ];
                var Kia = [
                'Select Car Name',
                'Kia Sonet',
                'Kia Seltos',
                'Kia Carens',
                'Kia EV6'
                ];
                var Lamborghini =[
                'Select Car Name',
                'Lamborghini Huracán',
                'Lamborghini Huracán STO',
                'Lamborghini Urus',
                'Lamborghini Revuelto',
                'Lamborghini Urus SE'
                ];
                var Land_Rover =[
                'Select Car Name',
                'Land Rover Defender',
                'Land Rover Range Rover',
                'Land Rover Range Rover Velar',
                'Land Rover Range Rover Sport',
                'Land Rover Range Rover Evoque',
                'Land Rover Discovery',
                'Land Rover Discovery Sport'
                ];
                var Lexus =[
                'Select Car Name',
                'Lexus ES',
                'Lexus LS',
                'Lexus NX',
                'Lexus RX',
                'Lexus LX',
                'Lexus LC 500h',
                'Lexus LM',
                'Lexus UX',
                'Lexus LBX',
                'Lexus GX'
                ];
                var Mahindra =[
                'Select Car Name',
                'Mahindra Thar',
                'Mahindra Thar Roxx',
                'Mahindra Scorpio',
                'Mahindra Scorpio N',
                'Mahindra XUV700',
                'Mahindra XUV 3XO',
                'Mahindra XUV400',
                'Mahindra Bolero',
                'Mahindra Bolero Neo',
                'Mahindra Bolero Neo Plus',
                'Mahindra Marazzo'
                ];
                var Maruti_Suzuki = [
                'Select Car Name',
                'Maruti Suzuki Alto K10',
                'Maruti Suzuki Alto 800',
                'Maruti Suzuki Swift',
                'Maruti Suzuki Dzire',
                'Maruti Suzuki Baleno',
                'Maruti Suzuki Celerio',
                'Maruti Suzuki Wagon R',
                'Maruti Suzuki Fronx',
                'Maruti Suzuki Brezza',
                'Maruti Suzuki Ertiga',
                'Maruti Suzuki Jimny',
                'Maruti Suzuki XL6',
                'Maruti Suzuki Eeco',
                'Maruti Suzuki Ciaz',
                'Maruti Suzuki Grand Vitara',
                ];
                var Mercedes_Benz = [
                'Select Car Name',
                'Mercedes-Benz A-Class Limousine',
                'Mercedes-Benz C-Class',
                'Mercedes-Benz E-Class',
                'Mercedes-Benz S-Class',
                'Mercedes-Benz CLS',
                'Mercedes-Benz GLA',
                'Mercedes-Benz GLC',
                'Mercedes-Benz GLE',
                'Mercedes-Benz G-Class',
                'Mercedes-Benz EQB',
                'Mercedes-Benz EQE',
                'Mercedes-Benz EQS',
                'Mercedes-Benz AMG C43',
                'Mercedes-Benz AMG GLC 43',
                'Mercedes-Benz Maybach S-Class',
                'Mercedes-Benz Maybach GLS',
                'Mercedes-Benz GLS',
                ];
                var Porsche = [
                'Select Car Name',
                'Porsche 718',
                '718 Boxster',
                'Porsche 911',
                '911 Carrera',
                'Taycan Sport Turismo',
                'Porsche Panamera',
                'Porsche Macan',
                'Macan EV',
                'Macan Turbo',
                'Cayenne',
                'Cayenne Coupe'
                ];
                var Renault = [
                'Select Car Name',
                'Renault Kwid',
                'Renault Triber',
                'Renault Kiger'
                ];
                var Rolls_Royce = [
                'Select Car Name',
                'Phantom',
                'Ghost',
                'Cullinan',
                'Dawn',
                'Spectre'
                ];
                var Skoda = [
                'Select Car Name',
                'Kushaq',
                'Slavia',
                'Kodiaq',
                'Superb',
                'Octavia'
                ];
                var Tata_Motors = [
                'Select Car Name',
                'Tata Punch',
                'Tata Altroz', 
                'Tata Tiago', 
                'Tata Tigo EV',
                'Tata Nexon', 
                'Tata Nexon EV Prime', 
                'Tata Safari', 
                'Tata Curvv EV',
                'Tata Punch EV', 
                'Tata Tiagor EV'
                ];
                var Tesla = [
                'Select Car Name',
                'Model S',
                'Model X',
                'Model 3',
                'Model Y',
                'Tesla Semi',
                'Cybertruck'
                ];
                var Toyota = [
                'Select Car Name',
                'Camry',
                'Corolla',
                'Land Cruiser',
                'Fortuner',
                'Prius',
                'Supra',
                ];
                var Volvo =[
                'Select Car Name',
                'Volvo S90',
                'Volvo V60',
                'Volvo V90',
                'Volvo XC90',
                'Volvo EX40'
                ];


                switch (brand.value) {
                case 'Aston Martin':
                carname.options.length = 0;
                  for (i = 0; i < Aston_Martin.length; i++) {
                    createOption(carname, Aston_Martin[i],Aston_Martin[i]);
                  }
                  break;
                case 'Audi':
                carname.options.length = 0;
                  for (i = 0; i < Audi.length; i++) {
                    createOption(carname, Audi[i], Audi[i]);
                  }
                  break;
                case 'BMW':
                carname.options.length = 0;
                  for (i = 0; i < BMW.length; i++) {
                    createOption(carname, BMW[i], BMW[i]);
                  }
                  break;
                  case 'Bugatti':
                carname.options.length = 0;
                  for (i = 0; i < Bugatti.length; i++) {
                    createOption(carname, Bugatti[i], Bugatti[i]);
                  }
                  break;
                  case 'Citroen':
                carname.options.length = 0;
                  for (i = 0; i < Citroen.length; i++) {
                    createOption(carname, Citroen[i], Citroen[i]);
                  }
                  break;
                  case 'Datsun':
                carname.options.length = 0;
                  for (i = 0; i < Datsun.length; i++) {
                    createOption(carname, Datsun[i], Datsun[i]);
                  }
                  break;
                  case 'Ferrari':
                carname.options.length = 0;
                  for (i = 0; i <Ferrari.length; i++) {
                    createOption(carname,Ferrari[i], Ferrari[i]);
                  }
                  break;
                  case 'Fiat':
                carname.options.length = 0;
                  for (i = 0; i < Fiat.length; i++) {
                    createOption(carname, Fiat[i], Fiat[i]);
                  }
                  break;
                  case 'Force':
                carname.options.length = 0;
                  for (i = 0; i <Force.length; i++) {
                    createOption(carname, Force[i], Force[i]);
                  }
                  break;
                  case 'Ford':
                carname.options.length = 0;
                  for (i = 0; i < Ford.length; i++) {
                    createOption(carname,Ford[i], Ford[i]);
                  }
                  break;
                  case 'Haval':
                carname.options.length = 0;
                  for (i = 0; i < Haval.length; i++) {
                    createOption(carname, Haval[i],Haval[i]);
                  }
                  break;
                  case 'Honda':
                carname.options.length = 0;
                  for (i = 0; i < Honda.length; i++) {
                    createOption(carname, Honda[i], Honda[i]);
                  }
                  break;
                  case 'Hyundai':
                carname.options.length = 0;
                  for (i = 0; i <Hyundai.length; i++) {
                    createOption(carname,Hyundai[i], Hyundai[i]);
                  }
                  break;
                  case 'Isuzu':
                carname.options.length = 0;
                  for (i = 0; i <Isuzu.length; i++) {
                    createOption(carname, Isuzu[i], Isuzu[i]);
                  }
                  break;
                  case 'Jaguar':
                carname.options.length = 0;
                  for (i = 0; i < Jaguar.length; i++) {
                    createOption(carname, Jaguar[i], Jaguar[i]);
                  }
                  break;
                  case 'Jeep':
                carname.options.length = 0;
                  for (i = 0; i <Jeep.length; i++) {
                    createOption(carname, Jeep[i], Jeep[i]);
                  }
                  break;
                  case 'Kia':
                carname.options.length = 0;
                  for (i = 0; i < Kia.length; i++) {
                    createOption(carname,Kia[i],Kia[i]);
                  }
                  break;
                  case 'Lamborghini':
                carname.options.length = 0;
                  for (i = 0; i < Lamborghini.length; i++) {
                    createOption(carname, Lamborghini[i],Lamborghini[i]);
                  }
                  break;
                  case 'Land Rover':
                carname.options.length = 0;
                  for (i = 0; i < Land_Rover.length; i++) {
                    createOption(carname, Land_Rover[i], Land_Rover[i]);
                  }
                  break;
                  case 'Lexus':
                carname.options.length = 0;
                  for (i = 0; i < Lexus.length; i++) {
                    createOption(carname, Lexus[i], Lexus[i]);
                  }
                  break;
                  case 'Mahindra':
                carname.options.length = 0;
                  for (i = 0; i < Mahindra.length; i++) {
                    createOption(carname, Mahindra[i], Mahindra[i]);
                  }
                  break;
                  case 'Maruti Suzuki':
                carname.options.length = 0;
                  for (i = 0; i < Maruti_Suzuki.length; i++) {
                    createOption(carname, Maruti_Suzuki[i], Maruti_Suzuki[i]);
                  }
                  break;
                  case 'Mercedes-Benz':
                carname.options.length = 0;
                  for (i = 0; i < Mercedes_Benz.length; i++) {
                    createOption(carname, Mercedes_Benz[i], Mercedes_Benz[i]);
                  }
                  break;
                  case 'Nissan':
                carname.options.length = 0;
                  for (i = 0; i < Nissan.length; i++) {
                    createOption(carname, Nissan[i], Nissan[i]);
                  }
                  break;
                  case 'Porsche':
                carname.options.length = 0;
                  for (i = 0; i <Porsche.length; i++) {
                    createOption(carname, Porsche[i], Porsche[i]);
                  }
                  break;
                  case 'Renault':
                carname.options.length = 0;
                  for (i = 0; i < Renault.length; i++) {
                    createOption(carname, Renault[i],Renault[i]);
                  }
                  break;
                  case 'Rolls-Royce':
                carname.options.length = 0;
                  for (i = 0; i < Rolls_Royce.length; i++) {
                    createOption(carname, Rolls_Royce[i], Rolls_Royce[i]);
                  }
                  break;
                  case 'Skoda':
                carname.options.length = 0;
                  for (i = 0; i < Skoda.length; i++) {
                    createOption(carname, Skoda[i], Skoda[i]);
                  }
                  break;
                  case 'Tata Motors':
                carname.options.length = 0;
                  for (i = 0; i < Tata_Motors.length; i++) {
                    createOption(carname, Tata_Motors[i], Tata_Motors[i]);
                  }
                  break;
                  case 'Tesla':
                carname.options.length = 0;
                  for (i = 0; i < Tesla.length; i++) {
                    createOption(carname, Tesla[i], Tesla[i]);
                  }
                  break;
                  case 'Toyota':
                carname.options.length = 0;
                  for (i = 0; i < Toyota.length; i++) {
                    createOption(carname, Toyota[i], Toyota[i]);
                  }
                  break;
                  case 'Volvo':
                carname.options.length = 0;
                  for (i = 0; i < Volvo.length; i++) {
                    createOption(carname, Volvo[i], Volvo[i]);
                  }
                  break;
                default:
                  ddl2.options.length = 0;
                  break;
              }
            }
            function createOption(ddl, text, value) {
              var opt = document.createElement('option');
              opt.value = value;
              opt.text = text;
              ddl.options.add(opt);
            }
        </script>
    </head>
    <body>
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
    <a id="populerstatustitle">Populer Cars</a>
    <div id="populercarsfame">
        <?php
                $query = "SELECT * FROM `carcorridor`.`cars` where status ='Populer' ORDER BY RAND()";
                $query_run = mysqli_query($conn,$query);
                $check_cars = mysqli_num_rows($query_run)>0;
                $count = 0;
                if($check_cars){
                    while($row =  mysqli_fetch_array($query_run)){
                        if($count <=5){
                            $count++;
                    ?>        
                    <div id="list">
                        <img id="carimage" src="<?php echo  $row['img'];?>">
                        <div id="carname"><a><?php echo  $row['carname'];?></a></div>
                        <div id="brand"><a><?php echo  $row['brand'];?></a></div>
                        <div id="price"><a><?php echo  moneyFormatIndia($row['price']) . "Rs";?></a></div>
                        <form method="post" action="newcardetails.php">
                        <input name="carid" type="text" style="visibility:hidden;position:absolute;" value="<?php echo  $row['id'];?>">
                        <input name="page" type="text" style="visibility:hidden;position:absolute;" value="newcarpage">
                        <button id="viewdetails" type="submit">View Details</button>
                        </form>
                    </div>
            <?php
                        }
                }
            }
        ?>
    <form method="post" action="onlyspecificcars.php">
    </div>
    <input style="visibility: hidden;position:absolute;" value="Populer" name="status">
    <button id="viewallpopulercars">View All Populer Cars</button>
    </form>
    <a id="newrelesestatustitle">Tranding Cars</a>
    <div id="newrelesecarsfame">
        <?php
                $aquery = "SELECT * FROM `carcorridor`.`cars` where status ='Tranding' ORDER BY RAND()";
                $aquery_run = mysqli_query($conn,$aquery);
                $acheck_cars = mysqli_num_rows($aquery_run)>0;
                $count = 0;
                if($acheck_cars){
                    while($arow =  mysqli_fetch_array($aquery_run)){
                        if($count <=5){
                            $count++;
                    ?>        
                    <div id="list">
                        <img id="carimage" src="<?php echo  $arow['img'];?>">
                        <div id="carname"><a><?php echo  $arow['carname'];?></a></div>
                        <div id="brand"><a><?php echo  $arow['brand'];?></a></div>
                        <div id="price"><a><?php echo  moneyFormatIndia($arow['price']) . "Rs";?></a></div>
                        <form method="post" action="newcardetails.php">
                        <input name="carid" type="text" style="visibility:hidden;position:absolute;" value="<?php echo  $arow['id'];?>">
                        <input name="page" type="text" style="visibility:hidden;position:absolute;" value="newcarpage">
                        <button id="viewdetails" type="submit">View Details</button>
                        </form>
                    </div>
            <?php
                        }
                }
            }
        ?>
    <form method="post" action="onlyspecificcars.php">
    </div>
    <input style="visibility: hidden;position:absolute;" value="Tranding" name="status">
    <button id="viewallnewrelesecars">View All Tranding Cars</button>
    </form>
    <a id="electstatustitle">Electric Cars</a>
    <div id="electcarsfame">
        <?php
                $bquery = "SELECT * FROM `carcorridor`.`cars` where status ='Electric' or fuel ='Battery Electric Vehicle' ORDER BY RAND()";
                $bquery_run = mysqli_query($conn,$bquery);
                $bcheck_cars = mysqli_num_rows($bquery_run)>0;
                $count = 0;
                if($bcheck_cars){
                    while($brow =  mysqli_fetch_array($bquery_run)){
                        if($count <=5){
                            $count++;
                    ?>        
                    <div id="list">
                        <img id="carimage" src="<?php echo  $brow['img'];?>">
                        <div id="carname"><a><?php echo  $brow['carname'];?></a></div>
                        <div id="brand"><a><?php echo  $brow['brand'];?></a></div>
                        <div id="price"><a><?php echo  moneyFormatIndia($brow['price']) . "Rs";?></a></div>
                        <form method="post" action="newcardetails.php">
                        <input name="carid" type="text" style="visibility:hidden;position:absolute;" value="<?php echo  $brow['id'];?>">
                        <input name="page" type="text" style="visibility:hidden;position:absolute;" value="newcarpage">
                        <button id="viewdetails" type="submit">View Details</button>
                        </form>
                    </div>
            <?php
                        }
                }
            }
        ?>
    <form method="post" action="onlyspecificcars.php">
    </div> 
    <input style="visibility: hidden;position:absolute;" value="Electric" name="status">
    <button id="viewallelectcars">View All Electric Cars</button>
    </form>
    <form method="post">
    <div id="filter">
        <label id="brandtext">Select Brand</label>
                <select id="filterbrand" onchange="configureDropDownLists(this,document.getElementById('filtercarname'))" name="filterbrand">
                    <option>Select Brand</option>
                    <option>Aston Martin</option>
                    <option>Audi</option>          
                    <option>BMW</option>
                    <option>Bugatti</option>
                    <option>Citroen</option>
                    <option>Datsun</option>
                    <option>Ferrari</option>
                    <option>Fiat</option>
                    <option>Force</option>
                    <option>Ford</option>
                    <option>Haval</option>
                    <option>Honda</option>
                    <option>Hyundai</option>
                    <option>Isuzu</option>
                    <option>Jaguar</option>
                    <option>Jeep</option>
                    <option>Kia</option>
                    <option>Lamborghini</option>
                    <option>Land Rover</option>
                    <option>Lexus</option>
                    <option>Mahindra</option>
                    <option>Maruti Suzuki</option>
                    <option>Mercedes-Benz</option>
                    <option>Nissan</option>
                    <option>Porsche</option>
                    <option>Renault</option>
                    <option>Rolls-Royce</option>
                    <option>Skoda</option>
                    <option>Tata Motors</option>
                    <option>Tesla</option>
                    <option>Toyota</option>
                    <option>Volvo</option>
                </select>
                <br>
                <label id="carnametext">Select Car Name</label>
                <select id="filtercarname" name="filtercarname">
                  <option>Select Car Name</option>
                </select>
                <button id="searchfilter" type="submit">Search</button>
    </div>
    </form>
    <a id="allcarsstatustitle">All New Cars</a>
    <div id="allcarsfame">
        <?php
                if($_SERVER['REQUEST_METHOD']=="POST"){
                    $brand = $_POST['filterbrand'];
                    $carname = $_POST['filtercarname']; 
                    if($carname == 'Select Car Name'){
                        $cquery = "SELECT * FROM `carcorridor`.`cars` where brand = '$brand' ORDER BY RAND()";
                    }
                    else{
                        $cquery = "SELECT * FROM `carcorridor`.`cars` where carname = '$carname' and brand = '$brand' ORDER BY RAND()";
                    }
                }
                else{
                    $cquery = "SELECT * FROM `carcorridor`.`cars` ORDER BY RAND()";
                }
                $cquery_run = mysqli_query($conn,$cquery);
                $ccheck_cars = mysqli_num_rows($cquery_run)>0;
                if($ccheck_cars){
                    while($crow =  mysqli_fetch_array($cquery_run)){
                    ?>        
                    <div id="card">
                        <img id="carimage" src="<?php echo  $crow['img'];?>">
                        <div id="carname"><a><?php echo  $crow['carname'];?></a></div>
                        <div id="brand"><a><?php echo  $crow['brand'];?></a></div>
                        <div id="price"><a><?php echo  moneyFormatIndia($crow['price']) . "Rs";?></a></div>
                        <form method="post" action="newcardetails.php">
                        <input name="carid" type="text" style="visibility:hidden;position:absolute;" value="<?php echo  $crow['id'];?>">
                        <input name="page" type="text" style="visibility:hidden;position:absolute;" value="newcarpage">
                        <button id="viewdetails" type="submit">View Details</button>
                        </form>
                    </div>
            <?php
                }
            }
        ?>
    </div>
    <div style="width: 100px;height:300px;position:relative;top:1800px;">
        -
    </div>
    </body>
</html>