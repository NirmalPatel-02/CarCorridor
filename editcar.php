<?php   
    session_start();
    $id =$_SESSION['new'];
    include("connection.php");
    if($_SERVER['REQUEST_METHOD']== "POST"){
      $carid = $_POST['carid'];
      $brand = $_POST['brand'];
      $carname = $_POST['carname'];
      $fuel = $_POST['fuel'];
      $ryear = $_POST['registrationyear'];
      $carownership = $_POST['carownership'];
      $km = $_POST['km'];
      $state = $_POST['state'];
      $city = $_POST['city'];
      $mobile = $_POST['mobile'];
      $price = $_POST['price'];
      $filename = $_FILES["uploadfile"]["name"];
      if($filename == NULL){
        $filename= $_POST['filename'];
        $folder=$filename;
      }
      else{
        $tempfile = $_FILES["uploadfile"]["tmp_name"];
        $folder="images/".$filename;
        move_uploaded_file($tempfile,$folder);
      }
      $sellerid = $_POST['sellerid'];
      $sql ="UPDATE `carcorridor`.`sellcars` SET brand = '$brand',carname = '$carname',price = '$price',fuel = '$fuel',registrationyear = '$ryear',carownership='$carownership',km='$km', city ='$city', state = '$state',mobile ='$mobile',img ='$folder' where id ='$carid'";
      mysqli_query($conn,$sql);
      echo '<script>alert("Details Updated Successfully")</script>';
    }
    $x=1;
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
        <link rel="stylesheet" href="Editcars.css">
    </head>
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
            function configureDropDownListsstate(state, carname) {
              var Gujarat = [
              'Select City',
              'Ahmedabad',
              'Surat',
              'Vadodara',
              'Rajkot',
              'Bhavnagar',
              'Jamnagar',
              'Junagadh',
              'Bhuj',
              'Gandhinagar',
              'Porbandar',
              'Anand',
              ];

              var Maharashtra = [
                'Select City',
              'Mumbai',
              'Pune',
              'Nagpur',
              'Thane',
              'Nashik',
              'Navi Mumbai'
              ];
              
              var UttarPradesh = [
                'Select City',
              'Agra',
              'Lucknow',
              'Varanasi',
              'Prayagraj',
              'Kanpur',
              'Mathura',
              'Vrindavan',
              'Noida',
              ];
              
              var Uttarakhand = [
                'Select City',
              'Dehradun',
              'Haridwar',
              'Rishikesh',
              'Nainital',
              'Haldwani',
              'Roorkee',
              'Kashipur',
              'Pantnagar',
              'Mussoorie',
              'Uttarkashi'
              ];
              
              var Karnataka = [
                'Select City',
              'Bengaluru',
              'Mysuru',
              'Mangaluru',
              'Belagavi',
              'Davanagere',
              'Ballari',
              'Shimoga'       
              ];
              
              var Odisha = [
                'Select City',
              'Bhubaneswar',
              'Cuttack',
              'Rourkela',
              'Berhampur',
              'Sambalpur',
              'Puri',
              'Balasore',
              'Bhadrak',
              'Baripada'    
              ];
              
              var Nagaland = [
                'Select City',
              'Kohima',
              'Dimapur',
              'Phek',
              'Mon',
              'Tuensang',
              'Longleng',
              'Kiphire'
              ];
              
              var Mizoram = [
                'Select City',
              'Aizawl',
              'Lunglei',
              'Champhai',
              'Saiha',
              'Thenzawl',
              'Khawbung'    
              ];
              
              var Meghalaya = [
                'Select City',
              'Shillong',
              'Tura',
              'Jowai',
              'Cherrapunji',
              'Nongstoin',
              'Nongpoh',
              'Dawki'    
              ];
              
              var Manipur = [
                'Select City',
              'Imphal',
              'Ukhrul',
              'Churachandpur',
              'Thoubal',
              'Senapati',
              'Bishnupur',    
              ];
              
              var Madhya_Pradesh  = [
                'Select City',
              'Indore',
              'Bhopal',
              'Gwalior',
              'Jabalpur',
              'Ujjain',
              'Mandu',
              'Sagar',
              'Orchha'
              ];
              
              var Kerala = [
                'Select City',
              'Thiruvananthapuram',
              'Kochi',
              'Kozhikode',
              'Kollam',
              'Thrissur',
              'Kottayam',
              'Malappuram',
              'Kannur'  
              ];
              
              var Jharkhand = [
                'Select City',
              'Ranchi',
              'Jamshedpur',
              'Dhanbad',
              'Bokaro',
              'Hazaribagh',
              'Giridih',
              'Deoghar'
              ];
              
              var Jammu_and_Kashmir = [
                'Select City',
              'Srinagar',
              'Jammu',
              'Leh',
              'Gulmarg',
              'Pahalgam',
              'Anantnag',
              'Udhampur',
              'Baramulla',
              'Kathua',
              'Sopore'
              ];
              
              var Himachal_Pradesh = [
                'Select City',
              'Shimla',
              'Manali',
              'Kufri',
              'Mandi',
              'Solan',
              'Bilaspur',
              'Chamba'
              ];
              
              var Haryana = [
                'Select City',
              'Gurugram',
              'Faridabad',
              'Karnal',
              'Panchkula',
              'Ambala',
              'Panipat',
              'Hisar',
              'Rohtak',
              'Yamunanagar',
              'Bhiwani'
              ];
              
              var Goa = [
                'Select City',
              'Panaji',
              'Vasco da Gama',
              'Margao',
              'Mapusa',
              'Ponda'
              ];
              
              var Chhattisgarh = [
                'Select City',
              'Raipur',
              'Bhilai',
              'Bilaspur',
              'Durg',
              'Jagdalpur',
              'Korba',
              'Ambikapur'
              ];
              
              var Bihar = [
                'Select City',
              'Patna',
              'Gaya',
              'Bhagalpur',
              'Darbhanga',
              'Sasaram',
              'Hajipur'
              ];
              
              var Assam = [
                'Select City',
              'Guwahati',
              'Dibrugarh',
              'Jorhat',
              'Silchar',
              'Tezpur',
              'Nagaon'
              ];
              
              var Arunachal_Pradesh = [
                'Select City',
              'Itanagar',
              'Pasighat',
              'Tawang',
              'Ziro',
              'Namsai',
              'Along'
              ];
              
              var Andhra_Pradesh = [
                'Select City',
              'Visakhapatnam',
              'Vijayawada',
              'Tirupati',
              'Guntur',
              'Nellore'
              ];

                switch (state.value) {
                case 'Gujarat':
                city.options.length = 0;
                  for (i = 0; i < Gujarat.length; i++) {
                    createOptionstate(city, Gujarat[i],Gujarat[i]);
                  }
                  break;
                case 'Maharashtra':
                city.options.length = 0;
                  for (i = 0; i < Maharashtra.length; i++) {
                    createOptionstate(city, Maharashtra[i],Maharashtra[i]);
                  }
                  break;
                case 'UttarPradesh':
                city.options.length = 0;
                  for (i = 0; i < UttarPradesh.length; i++) {
                    createOptionstate(city, UttarPradesh[i],UttarPradesh[i]);
                  }
                  break;
                  case 'Uttarakhand':
                city.options.length = 0;
                  for (i = 0; i < Uttarakhand.length; i++) {
                    createOptionstate(city, Uttarakhand[i],GujarUttarakhandat[i]);
                  }
                  break;
                  case 'Karnataka':
                city.options.length = 0;
                  for (i = 0; i < Karnataka.length; i++) {
                    createOptionstate(city, Karnataka[i],Karnataka[i]);
                  }
                  break;
                  case 'Odisha':
                city.options.length = 0;
                  for (i = 0; i < Odisha.length; i++) {
                    createOptionstate(city, Odisha[i],Odisha[i]);
                  }
                  break;
                  case 'Nagaland':
                city.options.length = 0;
                  for (i = 0; i < Nagaland.length; i++) {
                    createOptionstate(city, Nagaland[i],Nagaland[i]);
                  }
                  break;
                  case 'Mizoram':
                city.options.length = 0;
                  for (i = 0; i < Mizoram.length; i++) {
                    createOptionstate(city, Mizoram[i],Mizoram[i]);
                  }
                  break;
                  case 'Meghalaya':
                city.options.length = 0;
                  for (i = 0; i < Meghalaya.length; i++) {
                    createOptionstate(city, Meghalaya[i],Meghalaya[i]);
                  }
                  break;
                  case 'Manipur':
                city.options.length = 0;
                  for (i = 0; i < Manipur.length; i++) {
                    createOptionstate(city, Manipur[i],Manipur[i]);
                  }
                  break;
                  case 'Madhya Pradesh':
                city.options.length = 0;
                  for (i = 0; i < Madhya_Pradesh.length; i++) {
                    createOptionstate(city, Madhya_Pradesh[i],Madhya_Pradesh[i]);
                  }
                  break;
                  case 'Kerala':
                city.options.length = 0;
                  for (i = 0; i < Kerala.length; i++) {
                    createOptionstate(city, Kerala[i],Kerala[i]);
                  }
                  break;
                  case 'Jharkhand':
                city.options.length = 0;
                  for (i = 0; i < Jharkhand.length; i++) {
                    createOptionstate(city, Jharkhand[i],Jharkhand[i]);
                  }
                  break;
                  case 'Jammu and Kashmir':
                city.options.length = 0;
                  for (i = 0; i < Jammu_and_Kashmir.length; i++) {
                    createOptionstate(city, Jammu_and_Kashmir[i],Jammu_and_Kashmir[i]);
                  }
                  break;
                  case 'Himachal Pradesh':
                city.options.length = 0;
                  for (i = 0; i < Himachal_Pradesh.length; i++) {
                    createOptionstate(city, Himachal_Pradesh[i],Himachal_Pradesh[i]);
                  }
                  break;
                  case 'Haryana':
                city.options.length = 0;
                  for (i = 0; i < Haryana.length; i++) {
                    createOptionstate(city, Haryana[i],Haryana[i]);
                  }
                  break;
                  case 'Goa':
                city.options.length = 0;
                  for (i = 0; i < Goa.length; i++) {
                    createOptionstate(city, Goa[i],Goa[i]);
                  }
                  break;
                  case 'Chhattisgarh':
                city.options.length = 0;
                  for (i = 0; i < Chhattisgarh.length; i++) {
                    createOptionstate(city, Chhattisgarh[i],Chhattisgarh[i]);
                  }
                  break;
                  case 'Bihar':
                city.options.length = 0;
                  for (i = 0; i < Bihar.length; i++) {
                    createOptionstate(city, Bihar[i],Bihar[i]);
                  }
                  break;
                  case 'Assam':
                city.options.length = 0;
                  for (i = 0; i < Assam.length; i++) {
                    createOptionstate(city, Assam[i],Assam[i]);
                  }
                  break;
                  case 'Arunachal Pradesh':
                city.options.length = 0;
                  for (i = 0; i < Arunachal_Pradesh.length; i++) {
                    createOptionstate(city, Arunachal_Pradesh[i],Arunachal_Pradesh[i]);
                  }
                  break;
                  case 'Andhra Pradesh':
                city.options.length = 0;
                  for (i = 0; i < Andhra_Pradesh.length; i++) {
                    createOptionstate(city, Andhra_Pradesh[i],Andhra_Pradesh[i]);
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
            function createOptionstate(ddl, text, value) {
              var opt = document.createElement('option');
              opt.value = value;
              opt.text = text;
              ddl.options.add(opt);
            }
            
    </script>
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
        <div id="panel">
          <a href="sellmycars.php"><button id="sellcarbutton">Sell Car</button><br></a>
          <a href="editcar.php"><button id="historybutton" onclick="">Selling History</button></a>
          <a href="trades.php"><button id="trades">Trades</button></a>
        </div>
        <a id="header">Your Cars Currently On sale</a>
        <div id="adjust_box">
            <?php
                $query = "SELECT * FROM `carcorridor`.`sellcars` where seller = '$id'";
                $query_run = mysqli_query($conn,$query);
                $check_seller = mysqli_num_rows($query_run)>0;
                if($check_seller){
                    while($row = mysqli_fetch_array($query_run)){
                    ?>        
                    <div id="list">
                      <form method="get">
                        <div style="margin-left:40px;width:40px;height:30px;padding-top:5px;margin:5px">
                          <img src="<?php echo $row["img"]; ?>"  style="width:40px;heigth:30px;border:1px solid black;">
                        </div>
                        <div style="position:relative;top:-30px;left:100px;text-overflow:clip;width:390px;">
                        <a style="font-family:'Trebuchet MS';font-weight:bold;">CarName: <?php echo $row["carname"]; ?>(<?php echo $row["brand"]; ?>)</a>
                        </div>
                        <div style="position:relative;top:-48px;left:500px;text-overflow:clip;width:200px;">
                        <a style="font-family:'Trebuchet MS';font-weight:bold;">Rs: <?php echo moneyFormatIndia($row["price"]); ?></a>
                        </div>
                        <input id="tempid" type="text" name="tempid" value="<?php echo $row["id"]; ?>">
                        <button style="position:relative;top:-75px;left:630px;text-overflow:clip;width:35px;height:30px" id="editbutton" onclick="display()"></button>
                      </form>
                    </div><br>
            <?php
                }
            }
            ?>
        </div>
        <?php
          $GLOBALS['x']=0;
          if(!empty($_GET) && $_SERVER['REQUEST_METHOD'] == 'GET'){
            if($GLOBALS['x']==0){
              $showDiv = 'visible';
              $GLOBALS['x']=1;
            }
            $id = $_GET['tempid']; 
            $query = "SELECT * FROM `carcorridor`.`sellcars` where id = '$id'";
            $query_run = mysqli_query($conn,$query);
            $data = mysqli_fetch_array($query_run);
         }
        ?>
              <form id="sellform" method="post" enctype="multipart/form-data" style="visibility:<?php echo $showDiv; ?>">
                <div id="titleofform">UPDATE CAR DETAILS</div>
                <label id="brandtext">Select Brand</label>
                <input value="<?php echo $data["id"];?>" name="carid" style="visibility: hidden;">
                <select id="brand" onchange="configureDropDownLists(this,document.getElementById('carname'))" name="brand" >
                    <option><?php echo $data["brand"]; ?></option>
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
                <select id="carname" name="carname">
                  <option><?php echo $data["carname"]; ?></option>
                </select>
                <br>
                <label id="fueltext">Select Fuel Type</label>
                <select id="fuel" name="fuel">
                  <option><?php echo $data["fuel"]; ?></option>
                  <option>Petrol</option>
                  <option>Diesel</option>
                  <option>CNG</option>
                  <option>LPG</option>
                  <option>Battery Electric Vehicle</option>
                  <option>Plug-in Hybrid Electric Vehicle</option>
                  <option>Hybrid Electric Vehicle</option>
                  <option>Racing Fuel</option>
                </select>
                <br>
                <label id="registtext">Enter Registration Year</label>
                <select id="registrationyear" name="registrationyear">
                  <option><?php echo $data["registrationyear"]; ?></option>
                  <option>2024</option>
                  <option>2023</option>
                  <option>2022</option>
                  <option>2021</option>
                  <option>2020</option>
                  <option>2019</option>
                  <option>2018</option>
                  <option>2017</option>
                  <option>2016</option>
                  <option>2015</option>
                  <option>2014</option>
                  <option>2013</option>
                  <option>2012</option>
                  <option>2011</option>
                  <option>2010</option>
                  <option>2009</option>
                  <option>2008</option>
                  <option>2007</option>
                  <option>2006</option>
                  <option>2005</option>
                </select>
                <br>
                <label id="ownershiptext">Car Ownership</label>
                <select id="carownership" name="carownership">
                  <option><?php echo $data["carownership"]; ?></option>
                  <option>1st</option>
                  <option>2nd</option>
                  <option>3rd</option>
                  <option>4th</option>
                  <option>5th</option>
                  <option>6th</option>
                </select>
                <br>
                <label id="kmtext">KM Driven</label>
                <select id="km" name="km">
                  <option><?php echo $data["km"]; ?></option>
                  <option>00000 - 20000</option>
                  <option>20000 - 40000</option>
                  <option>40000 - 60000</option>
                  <option>60000 - 80000</option>
                  <option>80000 - 100000</option>
                  <option>100000 - 120000</option>
                  <option>120000 - 140000</option>
                  <option>140000+</option>
                </select>
                <br><br>
                <label id="location">Enter Your Location</label><br>
                <label id="statetext">State</label>
                <select id="state"  onchange="configureDropDownListsstate(this,document.getElementById('city'))" name="state">
                  <option><?php echo $data["state"]; ?></option>
                  <option>Gujarat</option>
                  <option>Maharashtra</option>
                  <option>UttarPradesh</option>
                  <option>Uttarakhand</option>
                  <option>Karnataka</option>
                  <option>Odisha</option>
                  <option>Nagaland</option>
                  <option>Mizoram</option>
                  <option>Meghalaya</option>
                  <option>Manipur</option>
                  <option>Madhya Pradesh</option>
                  <option>Kerala</option>
                  <option>Jharkhand</option>
                  <option>Jammu and Kashmir</option>
                  <option>Himachal Pradesh</option>
                  <option>Haryana</option>
                  <option>Goa</option>
                  <option>Chhattisgarh</option>
                  <option>Bihar</option>
                  <option>Assam</option>
                  <option>Arunachal Pradesh</option>
                  <option>Andhra Pradesh</option>
                </select>
                <label id="citytext">City</label>
                <select id="city" name="city">
                  <option><?php echo $data["city"]; ?></option>
                </select>
                <br>
                <label id="mobiletext">Mobile No</label>
                <input type="number" id="mobile" placeholder="+91" name="mobile" value="<?php echo $data["mobile"]; ?>" required>
                <br><br>
                <label id="imagetext">Uplode Image</label>  
                <input type="file" name="uploadfile" id="file"><br>
                <input type="text" value="<?php echo $data["img"] ?>" name="filename" style="visibility: hidden;">
                <label id="pricetext">Price</label>
                <input type="number" style="font-size: large;text-align:center;" id="price" placeholder="Rs 00,00,000" name="price" value="<?php echo $data["price"]; ?>" required><br><br>
                <input type="text" value="<?php echo $id?>" name="sellerid" style="visibility:hidden;">
                <close id="close" onclick="closeupdate()">X</close>
                <button type="submit" id="sellbutton">Update</button>
              </form><br>
          <div style="height:10px;position:absolute;top:120%;">
          -
          </div>
          <script>
            if ( window.history.replaceState ) {
              window.history.replaceState( null, null, window.location.href );
            }
            function closeupdate(){
              document.getElementById('sellform').style.visibility = 'hidden';
              <?php $GLOBALS['showDiv'] = 'hidden';?>
              <?php $GLOBALS['x'] = 0;?>
            }
          </script>
    </body>
</html>
